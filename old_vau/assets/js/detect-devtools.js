(function () {
  try {
    if (
      location.hostname === "localhost" ||
      location.hostname === "127.0.0.1"
    ) {
      return;
    }
  } catch (e) {}

  const DEBUG_THRESHOLD_MS = 100;
  const SIZE_DIFF_THRESHOLD = 200;
  const SESSION_KEY = "devtools_reloaded_v1";

  function DevToolsOpened() {
    if (sessionStorage.getItem(SESSION_KEY)) return;
    sessionStorage.setItem(SESSION_KEY, "1");
    console.warn("DevTools detected — reloading page (once per session).");
    setTimeout(() => {
      try {
        location.reload();
      } catch (e) {}
    }, 120);
  }
  (function perfCheck() {
    setInterval(() => {
      const start = performance.now();
      debugger;
      const duration = performance.now() - start;
      if (duration > DEBUG_THRESHOLD_MS) {
        DevToolsOpened();
      }
    }, 2000);
  })();

  (function toStringCheck() {
    const devtools = function () {};
    devtools.toString = function () {
      DevToolsOpened();
      return "";
    };
    const ping = () => {
      console.log("%c", devtools);
    };
    const interval = setInterval(ping, 1000);
    window.addEventListener("beforeunload", () => clearInterval(interval));
  })();

  (function sizeDiffCheck() {
    let lastOpen = false;
    setInterval(() => {
      const widthDiff = Math.abs(window.outerWidth - window.innerWidth);
      const heightDiff = Math.abs(window.outerHeight - window.innerHeight);
      const isOpen =
        widthDiff > SIZE_DIFF_THRESHOLD || heightDiff > SIZE_DIFF_THRESHOLD;
      if (isOpen && !lastOpen) {
        DevToolsOpened();
        lastOpen = true;
      } else if (!isOpen) {
        lastOpen = false;
      }
    }, 1000);
  })();
})();
