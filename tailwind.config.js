/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "resources/**/*.{vue,blade.php,js}",
        "./node_modules/tw-elements/dist/js/**/*.js"
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    10: "#F2F7FC",
                    20: "#DCEAFC",
                    30: "#C6DEFD",
                    40: "#AFD1FD",
                    50: "#99C4FD",
                    60: "#83B8FE",
                    70: "#6DABFE",
                    80: "#569EFE",
                    90: "#4092FF",
                    100: "#2A85FF",
                },
                secondary:{
                    100: "#0AB451",
                },
                extraPrimary: {
                    10: "#A5D1F0",
                    100: "#005DA5",
                },
                base: {
                    10: "#F9F9FB",
                    20: "#EFF1F5",
                    30: "#DCDFEA",
                    40: "#B9C0D4",
                    50: "#7D89AF",
                    60: "#5D6B98",
                    70: "#4A5578",
                    80: "#404869",
                    90: "#30374F",
                    100: "#111322",

                },

                "light-grey": "#F2F4F7",
                "dark": "#D0D5DD",
                "alert-green": "#12B76A",
                "alert-red": "#E93D3D",
                "alert-yellow" : "#F79009",
                "alert-error": "#F04438",
                "white": "#ffff",
            },
            fontSize: {
                xs: ["0.75em", "1.5"],
                sm: ["0.875em", "1.42"],
                base: ["1em", "1.75"],
                lg: ["1.125em", "1.6"],
                xl: ["1.25em", "1.6"],
                "2xl": ["clamp(1.25em, calc(1.25em + ((1vw - 7.68px) * 0.1736)), 1.375em)", "1.2"],
                "3xl": ["clamp(1.375em, calc(1.375em + ((1vw - 7.68px) * 0.1736)), 1.5em)", "1.2"],
                "4xl": ["clamp(1.5em, 0.8948em + 1.0017vw, 1.75em);", "1.21"],
                "5xl": ["clamp(1.75em, 0.5747em + 1.6694vw, 2em)", "1.21"],
                "6xl": ["clamp(1.75em, 0.7896em + 2.0033vw, 2.5em)", "1.4"],
                "48": ["clamp(2em, 0.5rem + 3.125vw, 3em)", "1.4"],
                "60": ["clamp(3em, 2.5em + 1.0416666666666665vw, 3.75em)", "1.4"],
                tc_xxs: ["0.67em", "1.5"],//12
                tc_xs: ["0.78em", "1.42"],//14
                tc_sm: ["0.89em", "1.75"],//16
                tc_base: ["clamp(0.889em, 1vw + 0.5em, 1em)", "1.77"],//18
                tc_lg: ["clamp(1em, 2vw + 0.5em, 1.111em)", "1.6"],// 20
                "tc_xl": ["clamp(1.12em, 1vw + 0.75em,  1.223em)", "1.2"],// 22
                "tc_2xl": ["clamp(1.222em, 1vw + 0.75em, 1.333em)", "1.2"],//24
                "tc_3xl": ["clamp(1.333em, 1vw + 1em, 1.556em)", "1.21"],//28
                "tc_4xl": ["clamp(1.556em, 1vw + 1.25em, 1.778em)", "1.21"],//32
                "tc_5xl": ["clamp(1.778em, 2vw + 1em, 2.222em)", "1.4"],//40
                "tc_6xl": ["clamp(2.222em, 3vw + 1em, 2.667em)", "1.4"],//48
                "tc_60": ["clamp(2.667em, 4vw + 1em, 3.333em)", "1.4"],//
               
            },

            fontFamily: {
                body: ["Inter", "sans-serif"],
            },

            boxShadow: {
                1: "0px 1px 2px rgba(16, 24, 40, 0.05)",
                2: "0px 4px 10px rgba(0,0,0,0.1)",
                3: "0px 5px 30px rgba(21, 48, 68, 0.04)",
                4: " 0px 4px 16px rgba(0, 0, 0, 0.08)",
                5: " 0px 4px 8px rgba(92, 15, 9, 0.1)",
                6: " 0px 40px 40px -40px rgba(0, 0, 0, 0.16)",
                7: "  0px -40px 40px -40px rgba(0, 0, 0, 0.40)",
                8: "0px 4px 6px -2px rgba(16, 24, 40, 0.03), 0px 12px 16px -4px rgba(16, 24, 40, 0.08)",
                9: ["0px 0px 10px rgba(0, 0, 0, 0.1)", "0px 60px 50px -30px rgba(0, 0, 0, 0.2)"],
                10: "0px 1px 2px 0px rgba(16, 24, 40, 0.06), 0px 1px 3px 0px rgba(16, 24, 40, 0.10)",
                11: "10px 10px 100px 15px rgba(102, 102, 102, 0.25)",
                12:   "0px 8px 40px  rgba(0, 0, 0, 0.08)",
                13:   "0px 3px 8px 0px rgba(0, 0, 0, 0.16)",
                14: "-4px 4px 32px 0px rgba(0, 0, 0, 0.16)",
                15: "0px 20px 40px -20px #00000029",
                16:"0px 16px 32px 0px rgba(188, 201, 214, 0.4)",
                17:"0px 1px 3px 0px #1018281A",
                


            },
            dropShadow: {
                "1": "0px 0px 40px rgba(0, 0, 0, 0.16)"
            },

            screens: {
                "xs-md": "480px",
                "md": "769px",
                "tablet-md": "992px",
                "tablet-lg": "1200px",
                "laptop-md": "1366px",
                "laptop-xl": "1440px",
            }


        },
    },
    plugins: [
        require("@mertasan/tailwindcss-variables"),
        require("tw-elements/dist/plugin.cjs")
    ],
};
