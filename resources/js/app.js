import './bootstrap';

function launchWebSdk(accessToken) {
    let snsWebSdkInstance = snsWebSdk
        .init(
            accessToken,
            // token update callback, must return Promise
            // Access token expired
            // get a new one and pass it to the callback to re-initiate the WebSDK
            () => this.getNewAccessToken()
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
            window.location.href = "/";
        })
        .on("idCheck.onError", (error) => {
            console.log("onError", error);
        })
        .build();

    // you are ready to go:
    // just launch the WebSDK by providing the container element for it
    snsWebSdkInstance.launch("#sumsub-websdk-container");
}

function getNewAccessToken() {
    return Promise.resolve(newAccessToken); // get a new token from your backend
}

document.addEventListener("sumsubtoken", (event) => {
    const data = event.detail;
    document.querySelector('#sumsub-websdk-container').classList.remove('hidden')
    launchWebSdk(data.token.token);
})