import { fetchData, fetchTourData, importWordpressPages, importWordpressPosts, importWordpressTrips } from "@/services/import";
import { defineStore } from "pinia";

export const useImportStore = defineStore("useImportStore", {
    state: () => ({
        websiteUrl: "",
        allPosts: null,
        postCount: 0,

        allPages: null,
        pageCount: 0,

        allTours: null,
        tourCount: 0,

        batchSize: 2,
        importType: null,
        step: 1,
        importTime: null,

        // Loading
        fetchPostLoading: false,
        fetchPageLoading: false,
        fetchTourLoading: false,
        importing: false,
        disableImportBtn: true,
        importSuccess: false,

        postImportedCount: 0,
        pageImportedCount: 0,
        tourImportCount: 0,

        importProgress: 0,
        importErrors: [],
        fetchError: null,
    }),

    getters: {
        getImportProgress() {
            if (this.importType.type === 'wp-post-page') {
                const totalItems = this.postCount + this.pageCount;
                if (totalItems === 0) return 0;

                // Calculate separate progress for posts and pages
                const postsProgress = this.postCount > 0 ? (this.postImportedCount / this.postCount) * 100 : 0;
                const pagesProgress = this.pageCount > 0 ? (this.pageImportedCount / this.pageCount) * 100 : 0;

                // Take the average of both progresses
                const averageProgress = (postsProgress + pagesProgress) / 2;
                return Math.round(Math.min(averageProgress, 100));
            } else if (this.importType.type === 'wp-travel-engine') {
                const totalItems = this.tourCount;
                if (totalItems === 0) return 0;

                // Calculate separate progress for posts and pages
                const toursProgress = this.tourCount > 0 ? (this.tourImportCount / this.tourCount) * 100 : 0;

                return Math.round(Math.min(toursProgress, 100));
            }
        }
    },

    actions: {
        async dispatchFetchPosts() {
            this.fetchPostLoading = true;
            let posts = [];
            const response = await fetchData({
                websiteUrl: `${this.websiteUrl}/wp-json/tripcart/v1/posts`,
            });
            posts = response.data.data;
            this.allPosts = posts;
            this.postCount = posts.length;
            this.fetchPostLoading = false;
        },

        async dispatchFetchPages() {
            this.fetchPageLoading = true;
            let pages = [];
            // const response = await fetch(`${this.websiteUrl}/wp-json/tripcart/v1/pages`);
            const response = await fetchData({
                websiteUrl: `${this.websiteUrl}/wp-json/tripcart/v1/pages`,
            });
            pages = response.data.data;
            this.allPages = pages;
            this.pageCount = pages.length;
            this.fetchPageLoading = false;

            this.calculatePostPageImportTime();
        },

        async dispatchFetchTours() {
            this.fetchTourLoading = true;
            let tours = [];
            const response = await fetchTourData({
                websiteUrl: `${this.websiteUrl}/wp-json/tripcart/v1/all-trips`,
            });
            tours = await response.data.data;
            this.allTours = tours;
            this.tourCount = tours.length;
            this.fetchTourLoading = false;

            this.calculateTourImportTime();
        },

        async calculateTourImportTime() {
            const trips = this.allTours;
            const batchSize = this.batchSize;
            const totalBatches = Math.ceil(trips.length / batchSize);
            const timePerBatch = 0.4;
            const totalTime = totalBatches * timePerBatch;
            this.importTime = totalTime;
        },

        async calculatePostPageImportTime() {
            const posts = this.allPosts;
            const pages = this.allPages;
            const batchSize = this.batchSize;
            const totalPostBatches = Math.ceil(posts.length / batchSize);
            const totalPageBatches = Math.ceil(pages.length / batchSize);
            const totalBatches = totalPostBatches + totalPageBatches;
            const timePerBatch = 0.4;
            const totalTime = totalBatches * timePerBatch;
            this.importTime = totalTime;
        },

        async dispatchPostImport() {
            this.importing = true;
            // const posts = this.allPosts;
            const posts = [
                {
                    "title": "12 great Adventurous Things to do in Nepal",
                    "slug": "adventurous-things-to-do-in-nepal",
                    "posted_date": "2014-12-20 04:25:55",
                    "updated_date": "2018-08-02 10:38:59",
                    "featured_image_url": "https:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/rafting-e1438945214312.jpg",
                    "excerpt": "Do you feel lost in the monotony of life in the concrete jungle? Are you looking for a life beyond the city pleasures and explore the unexplored? Are you a young and wild soul looking to explore and test your mental and physical limits? Wishing to try some stupefying, thrilling and mind-blowing adventures? Then, travel...",
                    "content": "Do you feel lost in the monotony of life in the concrete jungle? Are you looking for a life beyond the city pleasures and explore the unexplored? Are you a young and wild soul looking to explore and test your mental and physical limits? Wishing to try some stupefying, thrilling and mind-blowing adventures?\r\n\r\nThen, travel to Nepal!\r\n\r\nNepal might sound familiar to you as a south Asian country. Or, as a home to the mighty Mt Everest or the birthplace of Lord Buddha. True to its name as the Himalayan kingdom, Nepal does provide a perfect option for people of all backgrounds.\r\n\r\nThey can have a memorable and enriching travel experience with adventures to cherish for a lifetime. There are so many adventurous things to do in Nepal.\r\n<h2>1. Trekking in Nepal<\/h2>\r\n[caption id=\"attachment_17\" align=\"alignnone\" width=\"640\"]<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/Trekking-in-Nepal.jpg\"><img class=\"wp-image-17 size-large\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/Trekking-in-Nepal-1024x512.jpg\" alt=\"Trekking in Nepal\" width=\"640\" height=\"320\" \/><\/a> Photo Courtesy: High Mountain Zone[\/caption]\r\n\r\nNepal is a blessing on geographical variation. In the limited area of this small nation, you get to live in different terrains. They vary from tropical climate in the Terai region to the alpine in the Himalayas.\r\n\r\nWith eight out of the 10 highest peaks in the world and spellbinding places you can reach on foot, the best adventure one can have in Nepal is trekking.\r\n\r\nMany trekking options are available from a single day to ones that would demand months to complete. The cities of the country welcome you with a rich art, culture, and architecture. Whereas, the villages offer you the magnificent natural beauty.\r\n\r\nWhile trekking in the villages of Nepal, you get to witness the traditions and hospitality of the ethnic people. Also, you get to exhibit their antiquated lives. You walk past lush green pastures, terraced fields, thick forests and go close to some of the rare and unique wildlife.\r\n\r\nAll in all, you get to enjoy the mixture of nature and culture, traditions and wilderness all on the same trip. You can choose the busiest and most trodden trails. Or, you can choose the isolated peaks with serenity and solitude.\r\n\r\nWhichever route you choose, they offer you the best adventures in Nepal.\r\n\r\nFor best experiences, you need to challenge your physical limits and push your way to the destination. And you will get the tantalizing views of the snow covered peaks, glaciers, lakes and monasteries.\r\n\r\nYou will feel awesome in the most unexpected places that will make every step of the trek worthwhile.\r\n\r\nThe treks can either be in the lush hills of the hilly regions or to the base camps of the highest summits in the world. Even if you do not get to conquer the highest peaks, you get to be a part of a legacy set by many courageous adventurers.\r\n\r\n<strong>Planning trip to Nepal and need help?<\/strong>\r\n\r\n[gravityform id=\"9\" title=\"false\" description=\"true\" ajax=\"true\"]\r\n<h2>2. Bungee Jump \u201cgiving the edge to the jump\u201c<\/h2>\r\n[caption id=\"attachment_18\" align=\"alignnone\" width=\"685\"]<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/bungee-jumping-in-nepal.jpg\"><img class=\"wp-image-18 size-full\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/bungee-jumping-in-nepal.jpg\" alt=\"bungee jumping in nepal\" width=\"685\" height=\"390\" \/><\/a> Photo Courtesy: Ask The Nepal[\/caption]\r\n\r\nBungee Jump might not be an adventure exclusive to Nepal, but Bungee jump in Nepal is like no other!\r\n\r\nThere are only two spots for a bungee jump, the more popular one being the Last resort. The resort rests a few kilometers away from all the city amidst terraced slopes and lush forests. In such location, one gets to enjoy peace and solitude amidst the natural beauty.\r\n\r\nThe jump is the most exhilarating for a\u00a0 few minutes. Once when you stand at the edge of a bridge above one of the deepest gorges of the Bhotekoshi River.\r\n\r\nAnd, the next when you experience the longest free-fall of your life as you make your way down to the river.\r\n\r\nYou jump from an elevation of 3600 ft to experience a 100 m free-fall which is one of the highest natural jumps in 160 m deep gorge.\r\n\r\nWait! Do not panic! You will jump with the friendly instructors and the safety equipment and procedures. Although you get a nerve-wracking experience, it is safe.\r\n\r\nThe other Bungy Jumping is available in the Pokhara.\r\n<h2>3. Rafting: ride, float and then flow with the water<\/h2>\r\n[caption id=\"attachment_19\" align=\"alignnone\" width=\"640\"]<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/Rafting-in-Nepal.jpg\"><img class=\"wp-image-19 size-large\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/Rafting-in-Nepal-1024x685.jpg\" alt=\"Rafting in Nepal\" width=\"640\" height=\"428\" \/><\/a> Photo Courtesy: Loyal Travel[\/caption]\r\n\r\nIf walking or free falling doesn\u2019t give you the adrenaline rush when you have to try out the splashing and waving and twisting and turning sport of rafting.\r\n\r\nThe Nepali rivers flowing from the Himalayas with great speed and power are the perfect option for white water rafting.\r\n\r\nThe rivers flowing down from the Snow capped mountains provide the best rapids with many twists and turns.\r\n\r\nThe river water ensures you a thrilling experience. On surfing across the big boulders and sloppy riversides, you will enjoy dips in the cool rivers.\r\n<h2>4. Canyoning<\/h2>\r\n[caption id=\"attachment_20\" align=\"alignnone\" width=\"640\"]<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/canyoning-in-Nepal.jpg\"><img class=\"wp-image-20 size-large\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/canyoning-in-Nepal-1024x600.jpg\" alt=\"canyoning in Nepal\" width=\"640\" height=\"375\" \/><\/a> Photo Courtesy: The Last Resort[\/caption]\r\n\r\nIf you are a water sports lover then you have to try canyoning at least once in your life.\u00a0 Once you do it, you are sure to ask for more. You can do it en route to Chitwan National Park or Pokhara. You can do it in the different natural water ponds, majestic waterfalls, rock slides and jumping rocks. Once you complete, you fall into the clear turquoise ponds.\r\n\r\nOn climbing the slippery rocks, you allow yourself to have a complete mind-body coordinating experience.\u00a0 What an adventure, relishing all the greenery and serenity around.\r\n<h2>5. Jungle Safari : An adventure into the wild<\/h2>\r\n[caption id=\"attachment_21\" align=\"alignnone\" width=\"700\"]<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/Jungle-safari-Nepal.jpg\"><img class=\"wp-image-21 size-full\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/Jungle-safari-Nepal.jpg\" alt=\"Jungle safari Nepal\" width=\"700\" height=\"525\" \/><\/a> Photo Courtesy: Great Nepal Travels[\/caption]\r\n\r\nA jungle safari might not seem adventure at first. But, wait till you have the wildest experience of your life. Chitwan and Bardia are the best places in Nepal to relax and enjoy the tropical climate and greenery.\r\n\r\nThe Chitwan National Park and the Bardia National Park have the best stock of nature\u2019s gems. They have many rare and unique wildlife and plants under protection.\r\n\r\nThe jungle safari is an opportunity to witness the rare one-horned rhinoceros. Along with leopards, tigers and other exotic animals chilling in their natural habitat while riding an elephant.\r\n\r\nThis experience of witnessing the animals in the wild, not restricted by the bars of the zoo is an exciting and wild experience.\r\n<h2>6. Rock Climbing: So easy? Not really!<\/h2>\r\n[caption id=\"attachment_22\" align=\"alignnone\" width=\"600\"]<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/rock-wall-climbing-Nepal.jpg\"><img class=\"wp-image-22 size-full\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/rock-wall-climbing-Nepal.jpg\" alt=\"rock wall climbing \" width=\"600\" height=\"271\" \/><\/a> Photo Courtesy: Debit Travel[\/caption]\r\n\r\nRock climbing is one of the exciting and fun adventure sports in Nepal.\u00a0 Many natural rock faces in majestic settings make rock climbing possible in Nepal. Nepal provides a wide range of climbing sites for all. From beginners to intermediate and professional climbers.\r\n\r\nThe cliffs of Nepal offer some hair-raising spots for a cliffhanger experience. They are sure to challenge your physical and mental endurance. To conquer rocks, you can either join the basic rock climbing lessons for beginners. Or, if you are already an enthusiast you can try your skills at the various places that provide excellent rock climbing options.\r\n\r\nBesides these land and water adventures, there are many aerial adventures that will make your dream of flying come true.\r\n<h2>7. Paragliding: Fly like a bird<\/h2>\r\n[caption id=\"attachment_23\" align=\"alignnone\" width=\"800\"]<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/paragliding-in-nepal.jpg\"><img class=\"wp-image-23 size-full\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/paragliding-in-nepal.jpg\" alt=\"paragliding in nepal - Adventurous things to do\" width=\"800\" height=\"456\" \/><\/a> Photo Courtesy: Royalmt[\/caption]\r\n\r\nEver wondered how it feels to be a bird and then view the earth down. To soar above the highest peaks in the world, beautiful lakes, rivers, and forests are much fun filled.\r\n\r\nIf you want to break the monotony of your life, paragliding gives you this out-of-this-world experience. You see the beautiful topography of Nepal while gliding so far above.\r\n\r\nGiving a new twist to this old flight is Parahawking. There you fly parallel to the magnificent falcons. Parahawking involves feeding the Falcons while in the air by putting pieces of meat in your hand. And then following the birds on their flight. This is one unique, fun and adventurous thing to do in Nepal.\r\n<h2>8. Zip flyer<\/h2>\r\n[caption id=\"attachment_25\" align=\"alignnone\" width=\"640\"]<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/zip-flyer-Nepal.jpg\"><img class=\"wp-image-25 size-large\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/zip-flyer-Nepal-1024x682.jpg\" alt=\"zip-flyer Nepal\" width=\"640\" height=\"426\" \/><\/a> Photo Courtesy: Samrat nepal[\/caption]\r\n\r\nDo you want to fly (more like glide) from a higher spot to the lower plains? Do you wish a secured harness to the zip line? Then zip flyer could be the thrill you have been waiting for.\r\n\r\nThe zip flyer in Pokhara starts from Sarangkot and ends at Hemmja. It is the longest and hence, the most exciting zip flyer in the world covering a distance of 1,860 meters. Starting at an elevation of 1,625 m you end up at 960 m. You will engross in the majestic and captivating views of the various Mountains like Annapurna range, Dhaulagiri, Fishtail, Lamjung Himal. It also includes the panoramic view of the entire Pokhara valley with its beautiful lakes and other treasures.\r\n<h2>9. Everest Skydive: Jumping towards the summit!<\/h2>\r\n[caption id=\"attachment_26\" align=\"alignnone\" width=\"780\"]<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/Everest-Skydive.jpeg\"><img class=\"wp-image-26 size-full\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/Everest-Skydive-e1438946534674.jpeg\" alt=\"Everest Skye Diving- Adventurous things to do in Nepal\" width=\"780\" height=\"378\" \/><\/a> Photo Courtesy: Everest Skydive[\/caption]\r\n\r\nEven the title suggests the most extreme and bizarre of things in the world. Everest, the highest point on earth and skydiving the craziest sport! And what do you get when you combine the two -the best hair-raising adventure in the world!\r\n\r\nYou enjoy the flight higher than the highest peak in an airplane at 29,500 feet. And then you fly down to the landing site at either Syangboche airport or the Amadablam Base Camp. It is much thrill during free-fall after you gain such heights. Plus, the views of the Everest region with the breathtaking mountain views and the Sherpa settlements below makes this experience a lifetime achievement.\r\n\r\nThe best part of the dive is that you can either make it a solo achievement or do it with a loved one. With couple, you can strengthen a bond by sharing such an exciting and priceless moment!\r\n\r\nWhile these are some options for the adrenaline junkies with a fear for danger and adventure. There are some safer, easier yet exciting events for the rest.\r\n<h2>10. Mountain Photography: When the Himalayas pose for you<\/h2>\r\n[caption id=\"attachment_27\" align=\"alignnone\" width=\"640\"]<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/Mountain-Photography.jpg\"><img class=\"wp-image-27 size-large\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/Mountain-Photography-1024x497.jpg\" alt=\"Photo Courtesy: Kelontheroad\" width=\"640\" height=\"311\" \/><\/a> Photo Courtesy: Kelontheroad[\/caption]\r\n\r\nNepal is beautiful, astounding and mesmerizing. Not limited to person but even in photographs. For photography enthusiasts, Nepal is rich in its culture, terrain and natural treasures. Taking it a step further is mountain photography.\r\n\r\nIt includes trekking to the highest of places, going down to the lowest gorges, lakes, and rivers. And find the perfect scene at the perfect moment so that you can capture it for the rest of time.\r\n\r\nThroughout the trek, one can witness the rarest and most beautiful, exotic wildlife, plants, birds and butterflies that are a treasure to the entire world.\r\n\r\nThen, there are the cultural people who will mesmerize you with their traditional attires, antique lifestyles, unique cultures and friendly behaviors and hospitality. While the mountains will pose as backgrounds for your click. Apart from that, you will definitely want to capture the sunsets and sunrises in the mountains. Along with the clear night skies shining in starlight with a heavenly fairytale-like feeling.\r\n<h2>11. Mountain flights: Flying over the magnificent giants<\/h2>\r\n[caption id=\"attachment_28\" align=\"alignnone\" width=\"770\"]<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/mountain-flight.jpg\"><img class=\"wp-image-28 size-full\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/mountain-flight.jpg\" alt=\"Photo Courtesy: TreknClimb\" width=\"770\" height=\"350\" \/><\/a> Photo Courtesy: TreknClimb[\/caption]\r\n\r\nIf you want to witness the highest summit in the world but do not have the time or means to do so on your own foot, don\u2019t worry! There are many flights leaving every day to take you to the Himalayas. They allow you to witness the natural wonders of the world from a very close distance. You get to be among a very few people to have made it to the region minus the effort. Even better, the flight takes you through hills, above lakes, rivers, and forests to witness the spectacle Nepal.\r\n<h2>12. Mountain Biking: Adventure Unlimited<\/h2>\r\n[caption id=\"attachment_29\" align=\"alignnone\" width=\"640\"]<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/Clycling-in-Nepal.jpg\"><img class=\"wp-image-29 size-full\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/Clycling-in-Nepal.jpg\" alt=\"Photo Courtesy: Nepal Advisor\" width=\"640\" height=\"427\" \/><\/a> Photo Courtesy: Nepal Advisor[\/caption]\r\n\r\nThose who want to take their physical limits up a notch try out the mountain biking in Nepal. With the diverse terrain, you can go biking on a clean graveled road to bumpy, rough trails. Many bike routes are present in different cities from easy to difficult trails. You can choose to follow the generally used trails or make your own.\r\n\r\nCycling through valleys, from rivers to steep hills and rough dry mountains is fun-filled. You will enjoy picturesque greenery or the majestic mountains in the backdrop. And get chances to witness beautiful flowers, animals or birds along the way. Mountain biking is a much satisfying activity mixing the natural beauty with culture. And, test physical and mental limits to give you a tiring yet refreshing adventure.\r\n<h2>Conclusion<\/h2>\r\nAll these adventure activities are suitable for wild soul looking for delightful adventures. From conquering the highest of summits to covering the deep rivers and gorges, these events test your physical and mental limits.\r\n\r\nThey lighten up your mental burdens and freshen up your senses and develop the sense of adventure and achievement.\r\n\r\nSo get up, check out more about these and book your trips right away to have the experience all these adventures in Nepal.\r\n\r\nWhich of\u00a0 these fun activities in Nepal would you like to try? Leave us a comment below.\r\n\r\n<strong>Planning trip to Nepal and need help?<\/strong>\r\n\r\n[gravityform id=\"10\" title=\"false\" description=\"true\" ajax=\"true\"]",
                    "meta_title": "12 great Adventurous Things to do in Nepal",
                    "meta_description": "12 reasons you definitely need to travel Nepal, if you are looking for fun and adventure .Here are some fun and adventurous things to do in Nepal.",
                    "category_titles": [
                        "Things To Do",
                        "Treks"
                    ]
                },
                {
                    "title": "9 Steps to Find The Best Trekking Agencies in Nepal",
                    "slug": "best-trekking-agencies-in-nepal",
                    "posted_date": "2014-12-19 10:36:34",
                    "updated_date": "2018-10-01 10:34:52",
                    "featured_image_url": "https:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/Trekking-in-Nepal2.jpg",
                    "excerpt": "Many decide to do trekking in Nepal for their holiday. But, it is quite difficult to choose the best trekking agency. Because\u00a0 there are more than 1000 trekking agencies in Nepal. The choice of trekking agency is a critical decision as the entire trekking experience depends on the travel agency. Their management and the guide...",
                    "content": "Many decide to do trekking in Nepal for their holiday. But, it is quite difficult to choose the best trekking agency. Because\u00a0 there are more than 1000 trekking agencies in Nepal.\r\n\r\nThe choice of trekking agency is a critical decision as the entire trekking experience depends on the travel agency. Their management and the guide they provide.\r\n\r\nTo help you choose the best trekking agencies in Nepal, we have listed down some helpful tips to aid you to make the best decision.\r\n<h2>1. Know what you want and expect<\/h2>\r\n<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/know-your-requirements.jpg\"><img class=\"alignnone wp-image-658\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/know-your-requirements.jpg\" alt=\"know yourself before looking for travel agency\" width=\"647\" height=\"225\" \/><\/a>\r\n\r\nBefore looking for the travel agencies to trek with, you need to know what you expect from them.\r\n\r\nYour choices may\u00a0 include your budget, the level of comfort, the types of hotels you choose to live in the cities. Plus, the fitness level, language of the guides and the number of days you plan for the trek.\u00a0 Or, you may wish to involve in philanthropic activities while on your trek.\r\n\r\nDeciding what you want and what you wish to avoid during the trek is of prior importance while you choose a trekking agency.\r\n\r\nDon't know which trek to choose? Here is our list of <a href=\"https:\/\/trekroute.com\/trekking-in-nepal\">Top Ten Best treks in Nepal<\/a>. This article\u00a0 may give you some idea about the treks that may fit your requirements.\r\n\r\n<strong>Planning a trip to Nepal and need help?<\/strong>\r\n\r\n[gravityform id=\"9\" title=\"false\" description=\"true\" ajax=\"true\"]\r\n<h2>2. Registration, Licenses and Associations<\/h2>\r\n<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/registered-travel-agency-in-Nepal--e1440229729396.jpg\"><img class=\"alignnone wp-image-653 size-full\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/registered-travel-agency-in-Nepal--e1440229813497.jpg\" alt=\"Registed Travel agencey in Nepal\" width=\"450\" height=\"367\" \/><\/a>\r\n<p class=\"normal\"><span lang=\"EN\">It is very important for you to know if your trekking agency authorizes with licenses and registrations. <\/span><\/p>\r\n<p class=\"normal\"><span lang=\"EN\">Every trekking agency requires registration with Nepal Government, <a href=\"https:\/\/www.welcomenepal.com\/\"><span style=\"color: #1155cc\">Nepal Tourism Board<\/span><\/a> (NTB) and <a href=\"http:\/\/www.taan.org.np\"><span style=\"color: #1155cc\">Trekking Agencies\u2019 Association of Nepal<\/span><\/a> (TAAN) to conduct their services. <\/span><\/p>\r\n<p class=\"normal\"><span lang=\"EN\">If the trekking agency offers climbing, then it is important for them to register in <a href=\"http:\/\/www.nepalmountaineering.org\"><span style=\"color: #1155cc\">Nepal Mountaineering Association<\/span><\/a> (NMA). You can check the list of trekking agencies registered in TAAN via TAAN's website. <\/span><\/p>\r\n<p class=\"normal\"><span lang=\"EN\">You can also check their association with recognized organisations that will define the reliability of the company and its CSR approaches.<\/span><\/p>\r\n\r\n<h2>3. Client Reviews and testimonials<\/h2>\r\n<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/read-others-review.png\"><img class=\"alignnone size-full wp-image-656\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/read-others-review.png\" alt=\"Read reviews to find the best Trekking agency \" width=\"348\" height=\"428\" \/><\/a>\r\n<p class=\"normal\"><span lang=\"EN\">The testimonials on the website may give you basic idea about their business and their strengths. Some of the testimonials include the client\u2019s email address, which you can use to get more information on the agency's service. <\/span><\/p>\r\n<p class=\"normal\"><span lang=\"EN\">The websites like Lonely Planet and TripAdvisor may be a good way to get the reviews of various travel agencies and their services.<\/span><\/p>\r\n\r\n<h2>4. Cost and facilities<\/h2>\r\nAlthough the trekking route, the mountains and the views of the trek are much similar, the prices between the agency vary. Do not go searching for the cheapest cost for the trek. Cheapest may not always give you the best value for the money.\r\n\r\nTo find the reasonable cost it is necessary to match your needs with the facilities provided by the agency.\r\n\r\nAlmost every agency provides pick-up and drops services, accommodation throughout the journey, and responsible guides.\r\n\r\nIf you select policies that covers rescue operation in case of emergency, it demands greater price.\r\n<h2>5. Years of Experience<\/h2>\r\n<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/Years-of-Experience-Best-trekking-agency.jpg\"><img class=\"alignnone size-full wp-image-652\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/Years-of-Experience-Best-trekking-agency.jpg\" alt=\"Years of experience in choosing trekking agency\" width=\"636\" height=\"358\" \/><\/a>\r\n\r\nThe number of years a trekking company spent in the service helps to determine their service.\r\n\r\nThe longer time a company spends time on trekker's service, the high is the chance of better service they provide. As they grow mature, they provide the reliable services with time.\r\n\r\nTo learn about their service quality, you can check out their agency's reviews and recommendations.\r\n\r\nSome new trekking agencies opened by experienced guides can also be a good option.\r\n<h2>6. Send an Inquiry Email<\/h2>\r\n<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/inquiry-for-agency.jpg\"><img class=\"alignnone size-full wp-image-654\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/inquiry-for-agency.jpg\" alt=\"Inquire for the best trekking agaency\" width=\"400\" height=\"348\" \/><\/a>\r\n<p class=\"normal\"><span lang=\"EN\">It is always good to send an Inquiry email to many trekking companies. And know more about their facilities. <\/span><\/p>\r\n<p class=\"normal\"><span lang=\"EN\">The two way communication lets you know about the facilities and service they offer. Also, their response will help you clear your doubts and know about their work ethics.<\/span><\/p>\r\n\r\n<h2>7. Safety standards of the Agency<\/h2>\r\n<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/safety-standards-trekking-agency.gif\"><img class=\"alignnone size-full wp-image-657\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/safety-standards-trekking-agency.gif\" alt=\"starety standard to get best trekking agency\" width=\"300\" height=\"300\" \/><\/a>\r\n<p class=\"normal\"><span lang=\"EN\">Although trekking can be strenuous, it is generally not a dangerous activity. But it can become risky if you do not consider the necessary precautions on time. <\/span><\/p>\r\n<p class=\"normal\"><span lang=\"EN\">Before you book a trekking agency make sure they turn helpful at times of emergency. Check if they have great safety standards and good safety records. <\/span><\/p>\r\n<p class=\"normal\"><span lang=\"EN\">It is wise to know about various services they provide during an emergency like helicopter evacuations.<\/span><\/p>\r\n\r\n<h2>8. Agencies and their Guides<\/h2>\r\n<p class=\"normal\"><span lang=\"EN\">Guides are one of the most important factors that shape your trek experience. Make sure that the agency you chose provides you with a guide with valid guide certificates. It assures about your guide's training and expertise to assist you. <\/span><\/p>\r\n<p class=\"normal\"><span lang=\"EN\">Check whether your guides have insurance and proper gears because it is a must while going for trekking in remote places. <\/span><\/p>\r\n<p class=\"normal\"><span lang=\"EN\">Some trekking agencies also provide guides who speak other than English. <\/span><\/p>\r\n<p class=\"normal\"><span lang=\"EN\">If you look for agencies with multi language guides, you will be in benefit. These guides speak languages you are comfortable.<\/span><\/p>\r\n\r\n<h2>9. Interview with the guides<\/h2>\r\n<a href=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/interview-guide.jpg\"><img class=\"alignnone size-full wp-image-655\" src=\"http:\/\/trekroute.com\/wp-content\/uploads\/2014\/12\/interview-guide.jpg\" alt=\"Interiview the guide from trekking agency\" width=\"320\" height=\"311\" \/><\/a>\r\n\r\nAre you still confused about which travel agency to choose for your treks?\r\n\r\nIn that case, you\u00a0 may even interview various guides from different travel agencies. It will help you to find which of them are likely to meet your trekking expectations. You can decide who matches with your personality to assist you in the adventure.\r\n\r\nGuides are very important people while you trek. Your trekking experience depends on their knowledge and level of comfort with them.\r\n\r\nIt is good to know the guide\u2019s communication skills. His\/Her years of experience and personality type before you set up on the weeks long journey with them.\r\n<h2><strong>Recommended Trekking Agencies for Nepal (in no particular order)<\/strong><\/h2>\r\n<ul>\r\n \t<li><a href=\"http:\/\/www.magicalnepal.com\">Magical Nepal<\/a><\/li>\r\n \t<li><a href=\"https:\/\/himalayasonfoot.com\">Himalayas on Foot<\/a><\/li>\r\n \t<li><a href=\"https:\/\/mosaicadventure.com\">Mosaic Adventure<\/a><\/li>\r\n \t<li><a href=\"https:\/\/www.excitingnepal.com\/\">Exciting Nepal Treks and Expeditions<\/a><\/li>\r\n \t<li><a href=\"https:\/\/nepalecoadventure.com\/\">Nepal Eco Adventure<\/a><\/li>\r\n \t<li><a href=\"https:\/\/himalaya-discovery.com\">Himalaya Discovery<\/a><\/li>\r\n \t<li><a href=\"https:\/\/basecampadventure.com\/\">Base Camp Adventure Treks &amp; Expedition<\/a><\/li>\r\n \t<li><a href=\"https:\/\/eagleeyetrek.com\/\">Eagle Eye Treks and Expeditions\u00a0<\/a><\/li>\r\n \t<li><a href=\"http:\/\/www.nestadventure.com\/\">Nest Adventure<\/a><\/li>\r\n \t<li><a href=\"http:\/\/www.dreamhimalayan.com\/\">Dream Heaven Adventure<\/a><\/li>\r\n \t<li><a href=\"https:\/\/greatadventuretreks.com\/\">The Great Adventure Treks and Expedition Pvt Ltd<\/a><\/li>\r\n \t<li><a href=\"https:\/\/www.acethehimalaya.com\/\">Ace the Himalaya<\/a><\/li>\r\n \t<li><a href=\"https:\/\/www.nepalhiking.com\">Nepal Hiking Pvt. Ltd.<\/a><\/li>\r\n \t<li><a href=\"http:\/\/www.mount8850.com\/\">Mount Adventure Holidays<\/a><\/li>\r\n \t<li><a href=\"http:\/\/www.trekkingtrail.com\/\">Trekking Trail Nepal<\/a><\/li>\r\n \t<li><a href=\"http:\/\/www.visithimalayastrek.com\/\">Visit Himalaya Treks<\/a><\/li>\r\n \t<li><a href=\"https:\/\/www.nepaltrekkingplanner.com\">Nepal Trekking Planner<\/a><\/li>\r\n \t<li><a href=\"http:\/\/www.adventuregreathimalaya.com\">Adventure Great Himalaya Treks and Expedition<\/a><\/li>\r\n \t<li><a href=\"http:\/\/nepalguidetrekking.com\">Trekking Guide Team Adventure<\/a><\/li>\r\n \t<li><a href=\"http:\/\/www.nepalsocialtreks.com\/\">Nepal Social Treks &amp; Expedition<\/a><\/li>\r\n \t<li><a href=\"https:\/\/www.gofornepal.com\">Go For Nepal Treks &amp; Expedition<\/a><\/li>\r\n \t<li><a href=\"https:\/\/www.advadventures.com\/\">Advanced Adventures (Pvt.) Ltd.<\/a><\/li>\r\n \t<li><a href=\"https:\/\/bharaladventure.com\">Bharal Adventure Pvt. Ltd<\/a><\/li>\r\n \t<li><a href=\"https:\/\/www.sunriseadventuretrek.com\">Sunrise Adventures Trek and Expeditions Pvt Ltd<\/a><\/li>\r\n<\/ul>\r\n[gravityform id=\"11\" title=\"true\" description=\"true\"]\r\n<h2><strong>Conclusion<\/strong><\/h2>\r\nTo find the right trekking agency is quite challenging. You can follow the above mentioned steps to make wise decisions.\r\n\r\nIf you are still confused whether to hire a trekking agency or not, read Why to\u00a0 <a href=\"https:\/\/trekroute.com\/hire-trekking-company-in-nepal\">hire trekking agency in Nepal <\/a>and <a href=\"https:\/\/trekroute.com\/trekking-agency-in-nepal\">Why not<\/a>.\r\n\r\nWe wish you all the best for your hunt for the best travel Agency\r\n\r\nIf you have traveled to Nepal through a trekking agency, we love to know how you chose your travel agency and your experience with them.\u00a0 Was their service satisfying?\r\n\r\n<strong>Planning trip to Nepal and need help?<\/strong>\r\n\r\n[gravityform id=\"10\" title=\"false\" description=\"true\" ajax=\"true\"]",
                    "meta_title": "9 Steps to Find the Best Trekking Agencies in Nepal",
                    "meta_description": "Finding the best trekking agencies in Nepal is a challenging process. To help you we have listed 9 helpful tips to select best trekking companies in Nepal.",
                    "category_titles": [
                        "Trekking Tips"
                    ]
                }
            ];
            const batchSize = this.batchSize;

            for (let i = 0; i < posts.length; i += batchSize) {
                const batch = posts.slice(i, i + batchSize);
                const startTime = performance.now();
                try {
                    const response = await importWordpressPosts({
                        posts: batch,
                    });

                } catch (error) {
                    this.importErrors.push({
                        batch,
                        error: error.response?.data?.message || "Batch import failed",
                    });
                } finally {
                    const endTime = performance.now();
                    const timeTaken = endTime - startTime;
                    this.postImportedCount += batch.length;
                    console.log(`Batch ${i / batchSize + 1} took ${timeTaken} ms`);
                }
            }
        },

        async dispatchPageImport() {
            const pages = this.allPages;
            const batchSize = this.batchSize;

            for (let i = 0; i < pages.length; i += batchSize) {
                const batch = pages.slice(i, i + batchSize);
                try {
                    const response = await importWordpressPages({
                        pages: batch,
                    });
                    this.pageImportedCount += batch.length;
                } catch (error) {
                    this.importErrors.push({
                        batch,
                        error: error.response?.data?.message || "Batch import failed",
                    });
                } finally {
                    this.postImportedCount += batch.length;
                    this.importing = false;
                }
            }
            this.importSuccess = true;
        },

        async dispatchTourImport() {
            const trips = this.allTours;
            const batchSize = this.batchSize;

            for (let i = 0; i < trips.length; i += batchSize) {
                const batch = trips.slice(i, i + batchSize);
                try {
                    const response = await importWordpressTrips({
                        trips: batch,
                    });
                } catch (error) {
                    this.importErrors.push({
                        batch,
                        error: error.response?.data?.message || "Batch import failed",
                    });
                } finally {
                    this.tourImportCount += batch.length;
                }
            }
            this.importSuccess = true;
        },

        async clearData() {
            this.allPosts = null;
            this.allPages = null;
            this.allTours = null;
            this.postCount = 0;
            this.pageCount = 0;
            this.tourCount = 0;
            this.postImportedCount = 0;
            this.pageImportedCount = 0;
            this.tourImportCount = 0;
            this.importProgress = 0;
            this.importErrors = [];
            this.importTime = null;
            this.importing = false;
            this.disableImportBtn = true;
            this.fetchPostLoading = false;
            this.fetchPageLoading = false;
            this.fetchTourLoading = false;
        }
    }
});
