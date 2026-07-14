$(document).on("click", ".switch-lang", function () {
    const val = $(this).data("value");
    window.location.href = "/settings/language/" + val;
});

$(document).on("click", ".close-customizer", function () {
    const parent = $(this).closest(".customizer-contain");
    parent.removeClass("open");
    const pageWrapper = $(".page-wrapper");
    pageWrapper.removeClass("overlay");
});

function closeCustomizer() {
    const parent = $(".close-customizer").closest(".customizer-contain");
    parent.removeClass("open");
    const pageWrapper = $(".page-wrapper");
    pageWrapper.removeClass("overlay");
}

function loadCustomizer(header = "", size = "") {
    const customizer = $(".customizer-contain");
    customizer.addClass("open");
    customizer.addClass(size);

    const pageWrapper = $(".page-wrapper");
    pageWrapper.addClass("overlay");

    $(".customizer-header h5").html(header);
}

function openCustomizer(content = "") {
    const customizer = $(".customizer-contain");
    $(".customizer-body").html(content);
}

$(document).on("click", 'button[type="submit"]', function () {
    const spin = `<div class="spinner-border" style="width: 1rem; height: 1rem;" role="status">
            </div>`;
    const title = $(this).html();
    $(this).html(`${spin} ${title}`);
    setTimeout(() => {
        $(this).attr("disabled", true);
    }, 100);
});

function notify(
    status = "",
    message = "",
    type = "theme",
    delay = 2000,
    timer = 300,
) {
    $.notify(
        '<i class="fa fa-bell-o"></i><strong>' +
            status +
            "</strong> " +
            message,
        {
            type: type,
            allow_dismiss: true,
            delay: 2000,
            showProgressbar: true,
            timer: 300,
            animate: {
                enter: "animated fadeInDown",
                exit: "animated fadeOutUp",
            },
        },
    );
}

function loadingButton(btn) {
    const spin = `<div class="spinner-border" style="width: 1rem; height: 1rem;" role="status">
            </div>`;
    const title = btn.html();
    btn.html(`${spin} ${title}`);
    btn.attr("disabled", true);
}

function stopLoadingButton(btn) {
    btn.find(".spinner-border").remove();
    btn.attr("disabled", false);
}

$(document).on("submit", "form", function (e) {
    e.preventDefault();
});

function formatRupiah(angka, prefix) {
    var number_string = angka.replace(/[^,\d]/g, "").toString(),
        split = number_string.split(","),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        separator = sisa ? "." : "";
        rupiah += separator + ribuan.join(".");
    }

    rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
    return prefix == undefined ? rupiah : rupiah ? "Rp. " + rupiah : "";
}

$(document).on("keyup", 'input[data-decimal="true"]', function () {
    var id = $(this).attr("id");
    $(this).val(formatRupiah($(this).val()));
});


$(document).on('click', '.trigger-check', function(){
    if ($(this).is(":checked")) {
        $(".checkbox-list").each(function () {
            $(this).prop("checked", true);
        });
    } else {
        $(".checkbox-list").each(function () {
            $(this).prop("checked", false);
        });
    }
})