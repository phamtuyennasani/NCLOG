const plugin = require("tailwindcss/plugin");

module.exports = {
  plugins: [
    plugin(function ({ matchUtilities }) {
      const minViewport = 320;
      const maxViewport = 1230;

      const generateClamp = (value) => {
        const [minSize, maxSize] = value.split(",").map(parseFloat);
        const slope = ((maxSize - minSize) / (maxViewport - minViewport)) * 100;
        const intercept = minSize - (slope * minViewport) / 100;
        return `clamp(${minSize}px, calc(${slope}vw + ${intercept}px), ${maxSize}px)`;
      };

      matchUtilities(
        {
          "text-clamp": (value) => ({
            fontSize: generateClamp(value),
          }),
          "p-clamp": (value) => ({
            padding: generateClamp(value),
          }),
          "px-clamp": (value) => ({
            paddingLeft: generateClamp(value),
            paddingRight: generateClamp(value),
          }),
          "py-clamp": (value) => ({
            paddingTop: generateClamp(value),
            paddingBottom: generateClamp(value),
          }),
          "pt-clamp": (value) => ({
            paddingTop: generateClamp(value),
          }),
          "pr-clamp": (value) => ({
            paddingRight: generateClamp(value),
          }),
          "pb-clamp": (value) => ({
            paddingBottom: generateClamp(value),
          }),
          "pl-clamp": (value) => ({
            paddingLeft: generateClamp(value),
          }),
          "m-clamp": (value) => ({
            margin: generateClamp(value),
          }),
          "mx-clamp": (value) => ({
            marginLeft: generateClamp(value),
            marginRight: generateClamp(value),
          }),
          "my-clamp": (value) => ({
            marginTop: generateClamp(value),
            marginBottom: generateClamp(value),
          }),
          "mt-clamp": (value) => ({
            marginTop: generateClamp(value),
          }),
          "mr-clamp": (value) => ({
            marginRight: generateClamp(value),
          }),
          "mb-clamp": (value) => ({
            marginBottom: generateClamp(value),
          }),
          "ml-clamp": (value) => ({
            marginLeft: generateClamp(value),
          }),
        },
        { values: {} }, // Cho phép sử dụng bất kỳ giá trị nào, ví dụ: '16,32'
      );
    }),
    plugin(function ({ matchUtilities }) {
      const properties = {
        "w-vw": "width",
        "h-vw": "height",
        "min-w-vw": "minWidth",
        "min-h-vw": "minHeight",
        "max-w-vw": "maxWidth",
        "max-h-vw": "maxHeight",
        "p-vw": "padding",
        "px-vw": ["paddingLeft", "paddingRight"],
        "py-vw": ["paddingTop", "paddingBottom"],
        "pt-vw": "paddingTop",
        "pr-vw": "paddingRight",
        "pb-vw": "paddingBottom",
        "pl-vw": "paddingLeft",
        "m-vw": "margin",
        "mx-vw": ["marginLeft", "marginRight"],
        "my-vw": ["marginTop", "marginBottom"],
        "mt-vw": "marginTop",
        "mr-vw": "marginRight",
        "mb-vw": "marginBottom",
        "ml-vw": "marginLeft",
        "text-vw": "fontSize",
        "gap-vw": ["columnGap", "rowGap"],
        "gap-x-vw": "columnGap",
        "gap-y-vw": "rowGap",
        "right-vw": "right",
        "left-vw": "left",
        "top-vw": "top",
        "leading-vw": "leading",
        "bottom-vw": "bottom",
        "border-vw": "borderWidth",
        "border-x-vw": ["borderLeftWidth", "borderRightWidth"],
        "border-y-vw": ["borderTopWidth", "borderBottomWidth"],
        "border-t-vw": "borderTopWidth",
        "border-r-vw": "borderRightWidth",
        "border-b-vw": "borderBottomWidth",
        "border-l-vw": "borderLeftWidth",
        "border-tl-vw": "borderTopLeftWidth",
        "border-tr-vw": "borderTopRightWidth",
        "border-br-vw": "borderBottomRightWidth",
        "border-bl-vw": "borderBottomLeftWidth",
        "rounded-vw": "borderRadius",
        "rounded-t-vw": ["borderTopLeftRadius", "borderTopRightRadius"],
        "rounded-r-vw": ["borderTopRightRadius", "borderBottomRightRadius"],
        "rounded-b-vw": ["borderBottomLeftRadius", "borderBottomRightRadius"],
        "rounded-l-vw": ["borderTopLeftRadius", "borderBottomLeftRadius"],
        "rounded-tl-vw": "borderTopLeftRadius",
        "rounded-bl-vw": "borderBottomLeftRadius",
        "rounded-tr-vw": "borderTopRightRadius",
        "rounded-br-vw": "borderBottomRightRadius",
        "space-x-vw": "--tw-space-x-reverse",
        "space-y-vw": "--tw-space-y-reverse",
        "space-vw": "both",
        "letter-spacing-vw": "letterSpacing",
        "line-height-vw": "lineHeight",
        "flex-grow-vw": "flexGrow",
      };
      const vwBase = 1920;
      Object.entries(properties).forEach(([utility, cssProp]) => {
        matchUtilities(
          {
            [utility]: (value) => {
              const clean = value.replace(/[^0-9.\-]/g, "");
              const numericValue = parseFloat(clean);
              if (isNaN(numericValue)) return {};
              const calcValue = `calc((${numericValue} * 100vw) / ${vwBase})`;
              if (utility === "space-x-vw") {
                return {
                  "--tw-space-x-reverse": "0",
                  "margin-right": `calc(${calcValue} * var(--tw-space-x-reverse))`,
                  "margin-left": `calc(${calcValue} * calc(1 - var(--tw-space-x-reverse)))`,
                };
              }
              if (utility === "space-y-vw") {
                return {
                  "--tw-space-y-reverse": "0",
                  "margin-top": `calc(${calcValue} * calc(1 - var(--tw-space-y-reverse)))`,
                  "margin-bottom": `calc(${calcValue} * var(--tw-space-y-reverse))`,
                };
              }
              if (utility === "space-vw") {
                return {
                  "--tw-space-x-reverse": "0",
                  "--tw-space-y-reverse": "0",
                  "margin-right": `calc(${calcValue} * var(--tw-space-x-reverse))`,
                  "margin-left": `calc(${calcValue} * calc(1 - var(--tw-space-x-reverse)))`,
                  "margin-top": `calc(${calcValue} * calc(1 - var(--tw-space-y-reverse)))`,
                  "margin-bottom": `calc(${calcValue} * var(--tw-space-y-reverse))`,
                };
              }
              if (Array.isArray(cssProp)) {
                return cssProp.reduce((acc, prop) => {
                  acc[prop] = calcValue;
                  return acc;
                }, {});
              }
              return {
                [cssProp]: calcValue,
              };
            },
          },
          {
            values: {},
            supportsNegativeValues: false,
          },
        );
      });
    }),
  ],
};
