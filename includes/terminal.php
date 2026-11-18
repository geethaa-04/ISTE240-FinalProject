<?php 
    header("Cross-Origin-Opener-Policy: same-origin");
    header("Cross-Origin-Embedder-Policy: require-corp");
?>



<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>CheerpX Temporary Terminal</title>
  <style>
    body { margin: 0; background: #000; color: #fff; }
    #console { width: 100vw; height: 100vh; margin: 0; padding: 8px; box-sizing: border-box; }
  </style>
</head>
<body>
  <pre id="console"></pre>

  <script type="module">
    
    // 1. Import CheerpX from Leaning Technologies CDN
    import * as CheerpX from "https://cxrtnc.leaningtech.com/1.2.8/cx.esm.js";

    const sessionDbName = `cheerpx_temp_${crypto.randomUUID()}`;

    window.addEventListener("pagehide", () => {
      indexedDB.deleteDatabase(sessionDbName);
    });

    if (indexedDB.databases) {
      const dbs = await indexedDB.databases();
      for (const db of dbs) {
        if (db.name && db.name.startsWith("cheerpx_temp_") && db.name !== sessionDbName) {
          indexedDB.deleteDatabase(db.name);
        }
      }
    }

    // 2. Ensure this path points to a real .ext2 image on your server (or use CloudDevice)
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

        await cx.run("/bin/chown", ["-R", "1000:1000", "/home/user"], {
      uid: 0,
      gid: 0
    });

    // 2. Start the interactive bash shell as standard user (uid 1000)
    await cx.run("/bin/bash", ["--login"], {
      env: ["HOME=/home/user", "TERM=xterm", "USER=user"],
      cwd: "/home/user",
      uid: 1000,
      gid: 1000
    });
  </script>
</body>
</html>
