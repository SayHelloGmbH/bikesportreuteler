$(function () {
    load_data_bkg_img("#spacer-image");
    adjust_text_height(".one_half", ".c_grid_container");

    $(".fancy_rentme").fancybox({
        openEffect: "fade",
        closeEffect: "fade",
        maxWidth: 600,
        maxHeight: 800,
        width: "90%",
        height: "90%",
        autoSize: false,
    });
});

if (typeof window.mobileVw === "undefined") {
    window.mobileVw = 768;
}

//MENU
$(function () {
    if (verge.viewportW() >= window.mobileVw) {
        //desktop
        $("nav#main li.menu-item-has-children").each(function () {
            $(this)
                .find("a")
                .first()
                .append(
                    '<span class="submenutoggler"><i class="fa fa-angle-down"></i></span>'
                );
        });
        $("ul#menu-main-menu li.menu-item-has-children").hover(
            function () {
                $(this).find("i").addClass("fa-rotate-180");
                $(this).find("ul").slideDown(easingSpeed, easing);
            },
            function () {
                $(this).find("i").removeClass("fa-rotate-180");
                $(this).find("ul").slideUp(easingSpeed, easing);
            }
        );
    } else {
        // mobile
        $("nav#main ul.sub-menu a").each(function () {
            $(this).prepend('<i class="fa fa-long-arrow-right"></i> ');
        });
    }
});
function dotsloader() {
    if (dots < 3) {
        $("#dots").append(".");
        dots++;
    } else {
        $("#dots").html("");
        dots = 0;
    }
}

function toggle_menu() {
    $("#navigation").toggleClass("open");
    $(".navigation_overlay").fadeToggle(easingSpeed, easing);
}

$(function () {
    //responsive iFrame
    $("iframe").each(function () {
        if ($(this).hasClass("wrapped")) {
            return;
        }

        var str = $(this).attr("src");

        if (
            $(this).hasClass("wraped") ||
            str.toLowerCase().indexOf("vimeo") >= 0 ||
            str.toLowerCase().indexOf("youtube.com") >= 0
        ) {
            $(this).wrap("<div class='responsive-container'/>");
            $(this).addClass("wrapped");
            return;
        }
    });

    //Fancybox

    $("a:not(.nofancy)")
        .has("img")
        .each(function () {
            var img = $(this).find("img");
            if (img.hasClass("alignleft")) {
                $(this).addClass("alignleft");
            }
            if (img.hasClass("alignright")) {
                $(this).addClass("alignright");
            }
            if (img.hasClass("aligncenter")) {
                $(this).addClass("aligncenter");
            }
            $(this).addClass("fancy_img");
        });
    $("a.fancy_img").each(function () {
        var url = $(this).attr("href");
        var u = url.split(".");
        if (
            $(u).last()[0].toLowerCase() != "png" &&
            $(u).last()[0].toLowerCase() != "jpg" &&
            $(u).last()[0].toLowerCase() != "jpeg"
        ) {
            $(this).removeClass("fancy_img");
        }
    });
    $(".fancy_gallery").fancybox({
        padding: 0,
        openEffect: "elastic",
        closeEffect: "elastic",
    });
    $(".fancy_img").fancybox({
        padding: 0,
        openEffect: "elastic",
        closeEffect: "elastic",
    });
});

function load_data_bkg_img(e) {
    if ($(e).attr("data-bkg-full")) {
        //fallback for old Version of this Function
        var img = $(e).attr("data-bkg-full");
    } else {
        var vpw = verge.viewportW();
        if (vpw <= 350) {
            var img = $(e).attr("data-bkg-small");
        } else if (vpw <= 500) {
            var img = $(e).attr("data-bkg-medium");
        } else if (vpw <= 700) {
            var img = $(e).attr("data-bkg-large");
        } else if (vpw <= 1200) {
            var img = $(e).attr("data-bkg-page");
        } else {
            var img = $(e).attr("data-bkg-window");
        }
    }

    $("<img/>")
        .attr("src", img)
        .load(function () {
            $(this).remove();
            $(e).css("background-image", "url(" + img + ")");
        });
}

function adjust_text_height(e, parent) {
    if (verge.viewportW() <= 768) {
        return;
    }

    parent = parent || $(e.parent());

    var heights = [];
    $(parent)
        .find(e)
        .each(function () {
            heights.push($(this).height());
        });
    var maxheight = Math.max.apply(Math, heights);
    $(parent)
        .find(e)
        .each(function () {
            $(this).height(maxheight);
        });
}

function set_img_height(e) {
    var attr = $(e).attr("width");
    if (typeof attr !== typeof undefined && attr !== false) {
        var ratio = $(e).attr("height") / $(e).attr("width");
        $(e).css({
            height: $(e).width() * ratio,
        });
    }
}
