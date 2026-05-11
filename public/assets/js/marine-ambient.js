(function () {
    "use strict";

    const hero = document.querySelector("[data-marine-ambient]");
    if (!hero || hero.dataset.marineReady === "1") {
        return;
    }

    hero.dataset.marineReady = "1";

    const fishSvg = '<svg viewBox="0 0 88 36" aria-hidden="true" focusable="false"><path d="M52.7 18.1c-8.9 8.5-22.4 10.7-34.6 5.5C11 20.6 4.9 18 1.7 18c3.2 0 9.3-2.6 16.4-5.6 12.2-5.1 25.7-2.9 34.6 5.7Zm0 0c9.3-7.4 21.2-9.2 33.1-1.5-11.9 8-23.8 6.2-33.1 1.5Zm-26.6-4.7a2.7 2.7 0 1 0 0 5.4 2.7 2.7 0 0 0 0-5.4Z"/></svg>';
    const turtleSvg = '<svg viewBox="0 0 110 70" aria-hidden="true" focusable="false"><path d="M54.6 11.3c18.8 0 32.6 10.2 32.6 24.3S73.4 59.8 54.6 59.8 22 49.6 22 35.6s13.8-24.3 32.6-24.3Zm35.7 13.3c8.7-5 15.7-3.5 18.7 2.3-5.2 2.8-11.3 2.2-17.9-1.7l-.8-.6ZM18.7 24.5c-7.5 4.6-13.8 4-18.1-.1 4.8-5.1 11.2-5.5 18.1.1Zm12.4 32.2c-6.1 5-11.4 6-15.8 3.1 2.4-5.6 7.4-7.8 15.8-3.1Zm46.8 0c8.4-4.7 13.4-2.5 15.8 3.1-4.4 2.9-9.8 1.9-15.8-3.1Z"/></svg>';
    const raySvg = '<svg viewBox="0 0 132 62" aria-hidden="true" focusable="false"><path d="M66.2 4.9c18.8 0 32.4 18.2 64.3 24.9-29.5 3.4-39.1 24.2-58.7 26.7-3.9.5-7.7.5-11.5 0C40.7 54 31.1 33.2 1.6 29.8 33.5 23.1 47.3 4.9 66.2 4.9Zm-.2 18c-5.6 0-10.1 3-10.1 6.8s4.5 6.8 10.1 6.8 10.2-3 10.2-6.8S71.6 22.9 66 22.9Z"/></svg>';

    const ambient = hero.querySelector(".marine-ambient") || document.createElement("div");
    const hasStaticAmbient = ambient.parentElement === hero;

    ambient.classList.add("marine-ambient");
    ambient.setAttribute("aria-hidden", "true");

    if (hasStaticAmbient) {
        addDynamicBubbles(ambient);
        return;
    }

    ambient.appendChild(createMarineShape("marine-fish fish-1", fishSvg));
    ambient.appendChild(createMarineShape("marine-fish fish-2", fishSvg));
    ambient.appendChild(createMarineShape("turtle-1", turtleSvg));
    ambient.appendChild(createMarineShape("ray-1", raySvg));

    addDynamicBubbles(ambient);

    hero.prepend(ambient);

    function addDynamicBubbles(target) {
        const bubbleSettings = [
        [12, 72, 0.68, 14, -1],
        [18, 58, 0.48, 17, -7],
        [32, 80, 0.78, 18, -4],
        [46, 62, 0.58, 16, -10],
        [64, 78, 0.72, 20, -3],
        [76, 55, 0.46, 18, -12],
        [86, 72, 0.62, 15, -6],
        [91, 46, 0.42, 19, -14],
        [24, 42, 0.52, 20, -16],
        [54, 88, 0.66, 17, -9],
        ];

        bubbleSettings.forEach(function (settings) {
            const bubble = document.createElement("span");
            bubble.className = "bubble";
            bubble.style.left = settings[0] + "%";
            bubble.style.top = settings[1] + "%";
            bubble.style.setProperty("--bubble-size", settings[2] + "rem");
            bubble.style.setProperty("--bubble-duration", settings[3] + "s");
            bubble.style.setProperty("--bubble-delay", settings[4] + "s");
            target.appendChild(bubble);
        });
    }

    function createMarineShape(className, svg) {
        const node = document.createElement("span");
        node.className = className;
        node.innerHTML = svg;

        return node;
    }
})();
