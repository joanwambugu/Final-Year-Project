$(document).ready(function() {
    "use strict";

    // Check if Morris bar chart element exists
    if ($('#morris-bar-chart').length) {
        Morris.Bar({
            element: 'morris-bar-chart',
            data: [{
                y: '2006',
                a: 100,
                b: 90
            }, {
                y: '2007',
                a: 75,
                b: 65
            }, {
                y: '2008',
                a: 50,
                b: 40
            }, {
                y: '2009',
                a: 75,
                b: 65
            }, {
                y: '2010',
                a: 50,
                b: 40
            }, {
                y: '2011',
                a: 75,
                b: 65
            }, {
                y: '2012',
                a: 100,
                b: 90
            }],
            xkey: 'y',
            ykeys: ['a', 'b'],
            labels: ['A', 'B'],
            barColors: ['#343957', '#5873FE'],
            hideHover: 'auto',
            gridLineColor: '#eef0f2',
            resize: true
        });
    } else {
        console.error('Morris chart container not found!');
    }

    // Circle Progress
    if ($('#info-circle-card').length) {
        $('#info-circle-card').circleProgress({
            value: 0.70,
            size: 100,
            fill: {
                gradient: ["#a389d5"]
            }
        });
    }

    // Owl Carousel
    if ($('.testimonial-widget-one .owl-carousel').length) {
        $('.testimonial-widget-one .owl-carousel').owlCarousel({
            items: 1,
            loop: true,
            autoplay: false,
            autoplayTimeout: 2500,
            autoplayHoverPause: true,
            margin: 10,
            nav: false,
            dots: false
        });
    }

    // Vector Map
    if ($('#vmap13').length) {
        $('#vmap13').vectorMap({
            map: 'usa_en',
            backgroundColor: 'transparent',
            borderColor: 'rgb(88, 115, 254)',
            borderOpacity: 0.25,
            borderWidth: 1,
            color: 'rgb(88, 115, 254)',
            enableZoom: true,
            hoverColor: 'rgba(88, 115, 254)',
            hoverOpacity: null,
            normalizeFunction: 'linear',
            scaleColors: ['#b6d6ff', '#005ace'],
            selectedColor: 'rgba(88, 115, 254, 0.9)',
            selectedRegions: null,
            showTooltip: true
        });
    }

    // Pie Chart
    var nk = document.getElementById("sold-product");
    if (nk) {
        new Chart(nk, {
            type: 'pie',
            data: {
                defaultFontFamily: 'Poppins',
                datasets: [{
                    data: [45, 25, 20, 10],
                    borderWidth: 0,
                    backgroundColor: [
                        "rgba(89, 59, 219, .9)",
                        "rgba(89, 59, 219, .7)",
                        "rgba(89, 59, 219, .5)",
                        "rgba(89, 59, 219, .07)"
                    ],
                    hoverBackgroundColor: [
                        "rgba(89, 59, 219, .9)",
                        "rgba(89, 59, 219, .7)",
                        "rgba(89, 59, 219, .5)",
                        "rgba(89, 59, 219, .07)"
                    ]
                }],
                labels: ["one", "two", "three", "four"]
            },
            options: {
                responsive: true,
                legend: false,
                maintainAspectRatio: false
            }
        });
    }

    // CPU Load Chart
    var cpuLoad = document.getElementById("cpu-load");
    if (cpuLoad) {
        var data = [],
            totalPoints = 300;

        function getRandomData() {
            if (data.length > 0)
                data = data.slice(1);

            while (data.length < totalPoints) {
                var prev = data.length > 0 ? data[data.length - 1] : 50,
                    y = prev + Math.random() * 10 - 5;

                if (y < 0) {
                    y = 0;
                } else if (y > 100) {
                    y = 100;
                }

                data.push(y);
            }

            var res = [];
            for (var i = 0; i < data.length; ++i) {
                res.push([i, data[i]])
            }

            return res;
        }

        var plot = $.plot("#cpu-load", [getRandomData()], {
            series: {
                shadowSize: 0
            },
            yaxis: {
                min: 0,
                max: 100
            },
            xaxis: {
                show: false
            },
            colors: ["#007BFF"],
            grid: {
                color: "transparent",
                hoverable: true,
                borderWidth: 0,
                backgroundColor: 'transparent'
            },
            tooltip: true,
            tooltipOpts: {
                content: "Y: %y",
                defaultTheme: false
            }
        });

        function update() {
            plot.setData([getRandomData()]);
            plot.draw();
            setTimeout(update, 30);
        }

        update();
    }

    // Perfect Scrollbar
    if ($('.widget-todo').length) {
        const wt = new PerfectScrollbar('.widget-todo');
    }
    if ($('.widget-timeline').length) {
        const wtl = new PerfectScrollbar('.widget-timeline');
    }
});