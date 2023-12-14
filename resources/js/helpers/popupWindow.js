/**
 * Opens a popup window with custom options and positions it in the center of the screen.
 *
 * @returns {Window} The reference to the created popup window.
 */
export default function () {
    let defaultOptions = {
        width: 600,
        height: 720,
    };

    const screenLeft = window.screenLeft ?? window.screen.left;
    const screenTop = window.screenTop ?? window.screen.top;
    const width = window.innerWidth || document.documentElement.clientWidth;
    const height = window.innerHeight || document.documentElement.clientHeight;

    defaultOptions.left = width / 2 - defaultOptions.width / 2 + screenLeft;
    defaultOptions.top = height / 2 - defaultOptions.height / 2 + screenTop;

    let windowOptions = [];
    for (const [key, value] of Object.entries(defaultOptions)) {
        windowOptions.push(`${key}=${value}`);
    }

    const popupWindow = window.open("", "", windowOptions.join(","));

    return popupWindow;
}
