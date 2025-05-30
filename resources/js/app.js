import './bootstrap';
import '../css/app.css';
import snsWebSdk from '@sumsub/websdk';

document.addEventListener('livewire:init', () => {
    function launchWebSdk(accessToken) {
        console.log("launchWebSdk", accessToken);

        let snsWebSdkInstance = snsWebSdk
            .init(
                accessToken,
                // token update callback, must return Promise
                // Access token expired
                // get a new one and pass it to the callback to re-initiate the WebSDK
                () => getNewAccessToken(),
            )
            .withConf({
                lang: "en", //language of WebSDK texts and comments (ISO 639-1 format)
                theme: "dark",
            })
            .withOptions({
                addViewportTag: false,
                adaptIframeHeight: true
            })
            // see below what kind of messages WebSDK generates
            .on("idCheck.onStepCompleted", (payload) => {
                console.log("onStepCompleted", payload);
            })
            .on("idCheck.onError", (error) => {
                console.log("onError", error);

                setTimeout(() => {
                    snsWebSdkInstance.destroy();
                    window.location.href = '/';
                }, 3000)
            })
            .build();

        // you are ready to go:
        // just launch the WebSDK by providing the container element for it
        snsWebSdkInstance.launch("#sumsub-websdk-container");
    }

    function getNewAccessToken() {
        Livewire.first().dispatch('get-new-access-token');
        const token = Livewire.on("sumsubtoken", (event) => {
            const data = event.token;
            return data.token;
        })

        return Promise.resolve(token); // get a new token from your backend
    }

    Livewire.on("sumsubtoken", (event) => {
        const data = event.token;
        document.querySelector('#sumsub-websdk-container').classList.remove('hidden')
        launchWebSdk(data.token);
    })
})
