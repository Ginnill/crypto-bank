<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Função get_coin_balances
        DB::unprepared("
            CREATE OR REPLACE FUNCTION public.get_coin_balances(user_id_param bigint)
            RETURNS TABLE (
                user_id bigint,
                coin varchar,
                pending_values numeric,
                completed_values numeric,
                completed_fees numeric,
                pending_fees numeric
            ) LANGUAGE plpgsql AS \$function\$
            BEGIN
                RETURN QUERY
                SELECT
                    t.user_id,
                    t.coin,
                    SUM(CASE WHEN t.status = 'pending' THEN t.amount ELSE 0 END) AS pending_values,
                    SUM(CASE WHEN t.status = 'completed' THEN t.amount ELSE 0 END) AS completed_values,
                    SUM(CASE WHEN t.status = 'completed' THEN t.fee ELSE 0 END) AS completed_fees,
                    SUM(CASE WHEN t.status = 'pending' THEN t.fee ELSE 0 END) AS pending_fees
                FROM
                    transactions AS t
                WHERE
                    t.user_id = user_id_param
                GROUP BY
                    t.user_id, t.coin;
            END;
            \$function\$;
        ");

        // Função update_coin_balances
        DB::unprepared("
            CREATE OR REPLACE FUNCTION update_coin_balances()
            RETURNS TRIGGER AS \$\$
            DECLARE
                affected_user_id bigint;
                row RECORD;
            BEGIN
                affected_user_id := COALESCE(NEW.user_id, OLD.user_id);

                FOR row IN SELECT * FROM get_coin_balances(affected_user_id)
                LOOP
                    INSERT INTO coin_balances (user_id, coin, balance, created_at, updated_at)
                    VALUES (
                        row.user_id,
                        row.coin,
                        (row.completed_values + row.pending_values) - (row.completed_fees + row.pending_fees),
                        now(),
                        now()
                    )
                    ON CONFLICT (user_id, coin) DO UPDATE
                    SET 
                        balance = EXCLUDED.balance,
                        updated_at = now();
                END LOOP;

                RETURN NULL;
            END;
            \$\$ LANGUAGE plpgsql;
        ");

        // Trigger
        DB::unprepared("
            DROP TRIGGER IF EXISTS trigger_update_coin_balances ON transactions;

            CREATE TRIGGER trigger_update_coin_balances
            AFTER INSERT OR UPDATE OR DELETE ON transactions
            FOR EACH ROW
            EXECUTE FUNCTION update_coin_balances();
        ");
    }

    public function down(): void
    {
        DB::unprepared("
            DROP TRIGGER IF EXISTS trigger_update_coin_balances ON transactions;
            DROP FUNCTION IF EXISTS update_coin_balances();
            DROP FUNCTION IF EXISTS get_coin_balances(bigint);
        ");
    }
};
