<?php 
    header("Cross-Origin-Opener-Policy: same-origin");
    header("Cross-Origin-Embedder-Policy: require-corp");
?>

<!--Add the terminal.css stylesheet!-->

<section class="terminal-container">
  <pre id="console"></pre>

  <script type="module">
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

    await cx.run("/bin/bash", ["--login"], {
      env: ["HOME=/home/user", "TERM=xterm", "USER=user"],
      cwd: "/home/user",
      uid: 1000,
      gid: 1000
    });
  </script>
</section>
</html>
