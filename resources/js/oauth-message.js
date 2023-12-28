// @ts-check

window.opener.postMessage({
    userEmail: document.body.dataset.userEmail,
    registered: true,
});

window.close();
