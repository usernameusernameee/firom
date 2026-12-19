const output = document.querySelector("#output");
const closeBtn = document.querySelector("#close");
function writeToScreen(message) {
    const pElem = document.createElement("p");
    pElem.textContent = message;
    output.appendChild(pElem);
};
if (!("WebSocketStream" in self)) {
  writeToScreen("Your browser does not support WebSocketStream");
} else {
    const wsURL = "ws://127.0.0.1/";
    const wss = new WebSocket(wsURL);
    console.log(wss.url);
    async function start() {
        const { readable, writable, extensions, protocol } = await wss.opened;
        writeToScreen("CONNECTED");
        closeBtn.disabled = false;
        const reader = readable.getReader();
        const writer = writable.getWriter();
        writer.write("ping");
        writeToScreen("SENT: ping");
        /*while (true) {
            const [ value, done ] = await reader.read();
            writeToScreen(`RECEIVED: ${value}`);

            if (done) {
                break;
            }
            setTimeout(async () => {
                try {
                    await writer.write("ping");
                    writeToScreen("SENT: ping");
                } catch (e) {
                    writeToScreen(`Error writing to socket: ${e.message}`);
                }
            }, 5000);
        }*/
    }
    start();
    //}
    wss.closed.then((result) => {
        writeToScreen(
            `DISCONNECTED: code ${result.closeCode}, message "${result.reason}"`,
        );
        console.log("Socket closed", result.closeCode, result.reason);
    });
    closeBtn.addEventListener("click", () => {
        wss.close({
            closeCode: 1000,
            reason: "That's all folks",
        });
        closeBtn.disabled = true;
    });
};
