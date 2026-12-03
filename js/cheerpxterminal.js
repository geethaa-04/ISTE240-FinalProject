import * as CheerpX from "https://cxrtnc.leaningtech.com/1.2.8/cx.esm.js";

const sessionDbName = `cheerpx_temp_${crypto.randomUUID()}`;

if (indexedDB.databases) {
    const dbs = await indexedDB.databases();
    for (const db of dbs) {
    if (db.name && db.name.startsWith("cheerpx_temp_") && db.name !== sessionDbName) {
        indexedDB.deleteDatabase(db.name);
    }
    }
}

const blockDevice = await CheerpX.CloudDevice.create(
    "wss://disks.webvm.io/debian_large_20230522_5044875331.ext2"
);
const idbDevice = await CheerpX.IDBDevice.create(sessionDbName);
const overlayDevice = await CheerpX.OverlayDevice.create(blockDevice, idbDevice);

const cx = await CheerpX.Linux.create({
    mounts: [
    { type: "ext2", path: "/", dev: overlayDevice },
    { type: "devs", path: "/dev" },
    { type: "devpts", path: "/dev/pts" },
    { type: "proc", path: "/proc" }
    ]
});

const consoleEl = document.getElementById("console");
cx.setConsole(consoleEl);
consoleEl.focus();

// set permissions
await cx.run("/bin/chown", ["-R", "1000:1000", "/home/user"], {
    uid: 0,
    gid: 0
});

await cx.run("/bin/bash", ["--login"], {
    env: ["HOME=/home/user", "TERM=xterm", "USER=user"],
    cwd: "/home/user",
    uid: 1000,
    gid: 1000
});

// so uh saving terminal state or smth: (yipeee)
// idk if this is up to standard but will be holding a variable 
// for the json string of the terminal state and then POSTing upon 
// tab exit or hidden, and will only be saved with a database query
// if a session_name is present (client has logged in)

let terminalState = "{}"; // no state yet

let updatedQueue = false; // Lock another save call until the previous one is complete
function saveTerminalState() {
    if (updatedQueue) { return };
    updatedQueue = true;

    setTimeout(() => {
        terminalState = JSON.stringify({
            timestamp: Date.now(),
            terminal: consoleEl.innerText
        });
        updatedQueue = false; // Unlock
    }, 50);
}

// When enter is pressed save terminal state
// consoleEl.addEventListener("keydown", (event) => {
//     if (event.key === "Enter") {
//         saveTerminalState();
//     }
// });

window.addEventListener("pagehide", () => {
    // send a POST to backend if Session Key exist


    // then delete database
    indexedDB.deleteDatabase(sessionDbName);
});