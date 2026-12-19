(function () {
    if (document.querySelectorAll("[data-provider]").length > 0) {
        var cur = document.currentScript && document.currentScript.src;
        var base = cur ? cur.replace(/assets\/js\/plugins\.js.*$/, "") : "";
        var s = document.createElement("script");
        s.src = base + "assets/libs/flatpickr/flatpickr.min.js";
        s.defer = true;
        document.head.appendChild(s);
    }
})();
