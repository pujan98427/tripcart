module.exports = function (grunt) {
    grunt.registerTask("download-google-fonts", function () {
        const done = this.async();
        const axios = require("axios");
        const fs = require("fs");

        const apiKey = 'AIzaSyDu1nDK2o4FpxhrIlNXyPNckVW5YP9HRu8';
        const url = `https://www.googleapis.com/webfonts/v1/webfonts?key=${apiKey}`;

        axios.get(url)
            .then(response => {
                if (response.status === 200) {
                    const fonts = response.data.items.map(font => ({
                        family: font.family,
                        variants: font.variants,
                        category: font.category
                    }));

                    const output = `export default ${JSON.stringify(fonts, null, 4)};`;

                    fs.writeFile("./resources/js/helpers/googleFonts.js", output, err => {
                        if (!err) {
                            console.log("Google Fonts Updated!");
                            done();
                        } else {
                            console.error("Error writing file:", err);
                            done(false);
                        }
                    });
                } else {
                    console.error(`Failed to fetch Google Fonts: ${response.status}`);
                    done(false);
                }
            })
            .catch(error => {
                console.error(`Error: ${error.message}`);
                done(false);
            });
    });

    grunt.registerTask('google-fonts', function () {
        grunt.task.run('download-google-fonts');
    });
};