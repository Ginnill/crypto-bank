<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Função get_balance
        DB::unprepared("
            CREATE OR REPLACE FUNCTION get_balance(user_id_param bigint)
            RETURNS TABLE (
                user_id bigint,
                pending_values numeric(20,8),
                completed_values numeric(20,8),
                completed_fees numeric(10,2),
                pending_fees numeric(10,2)
            ) AS \$\$
            BEGIN
                RETURN QUERY
                SELECT
                    t.user_id,
                    SUM(CASE WHEN t.status = 'pending' THEN t.amount ELSE 0 END) AS pending_values,
                    SUM(CASE WHEN t.status = 'completed' THEN t.amount ELSE 0 END) AS completed_values,
                    SUM(CASE WHEN t.status = 'completed' THEN t.fee ELSE 0 END) AS completed_fees,
                    SUM(CASE WHEN t.status = 'pending' THEN t.fee ELSE 0 END) AS pending_fees
                FROM transactions AS t
                WHERE t.user_id = user_id_param
                GROUP BY t.user_id;
            END;
            \$\$ LANGUAGE plpgsql;
        ");

        // Função update_total_balance
        DB::unprepared("
            CREATE OR REPLACE FUNCTION update_total_balance()
            RETURNS TRIGGER AS \$\$
            DECLARE
                affected_user_id bigint;
                b RECORD;
            BEGIN
                affected_user_id := COALESCE(NEW.user_id, OLD.user_id);

                SELECT * INTO b FROM get_balance(affected_user_id);

                INSERT INTO total_balances (user_id, balance, paid_fees, created_at, updated_at)
                VALUES (b.user_id, (b.completed_values + b.pending_values) - (b.completed_fees + b.pending_fees), b.completed_fees, now(), now())
                ON CONFLICT (user_id) DO UPDATE
                SET 
                    balance = EXCLUDED.balance,
                    paid_fees = EXCLUDED.paid_fees,
                    updated_at = now();

                RETURN NULL;
            END;
            \$\$ LANGUAGE plpgsql;
        ");

        // Trigger
        DB::unprepared("
            DROP TRIGGER IF EXISTS trigger_update_total_balance ON transactions;

            CREATE TRIGGER trigger_update_total_balance
            AFTER INSERT OR UPDATE OR DELETE ON transactions
            FOR EACH ROW
            EXECUTE FUNCTION update_total_balance();
        ");
    }

    public function down(): void
    {
        DB::unprepared("
            DROP TRIGGER IF EXISTS trigger_update_total_balance ON transactions;
            DROP FUNCTION IF EXISTS update_total_balance();
            DROP FUNCTION IF EXISTS get_balance(bigint);
        ");
    }
};
