<section id="choose-coin">
    <div class="container mx-auto p-5">
        <h1 class="text-3xl md:text-5xl font-bold text-center mx-auto">Create your wallet</h1>
        <p class="text-center mt-3">Choose the coins you want to create a wallet for</p>
        <form class="flex flex-col gap-5 mx-auto max-w-3xl mt-10 bg-neutral-700/30 p-5 rounded-3xl">
            <label class="flex cursor-pointer bg-neutral-700/30 hover:bg-neutral-700/60 justify-between p-5 rounded-3xl" for="btc">
                <span>Bitcoin </span>
                <input id="btc" class="accent-green-600 w-5 h-5 checked:border-red-400" type="checkbox" name="btc" value="btc" />
            </label>

            <label class="flex cursor-pointer bg-neutral-700/30 hover:bg-neutral-700/60 justify-between p-5 rounded-3xl" for="eth">
                <span>Ethereum </span>
                <input id="eth" class="accent-green-600 w-5 h-5 checked:border-red-400" type="checkbox" name="eth" value="eth" />
            </label>

            <label class="flex cursor-pointer bg-neutral-700/30 hover:bg-neutral-700/60 justify-between p-5 rounded-3xl" for="sol">
                <span>Solana </span>
                <input id="sol" class="accent-green-600 w-5 h-5 checked:border-red-400" type="checkbox" name="sol" value="sol" />
            </label>

            <label class="flex cursor-pointer bg-neutral-700/30 hover:bg-neutral-700/60 justify-between p-5 rounded-3xl" for="doge">
                <span>Doge </span>
                <input id="doge" class="accent-green-600 w-5 h-5 checked:border-red-400" type="checkbox" name="doge" value="doge" />
            </label>

            <button type="submit" class="w-full mt-5">
                salvar
            </button>
        </form>
    </div>
</section>
