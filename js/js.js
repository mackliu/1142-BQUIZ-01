// JavaScript Document
$(document).ready(function(e) {
    // Keep original hover logic if needed, but Bootstrap Dropdowns are better
    $(".mainmu").mouseover(function() {
        $(this).children(".mw").stop().slideDown();
    }).mouseout(function() {
        $(this).children(".mw").stop().slideUp();
    });
});

function lo(x) {
    location.replace(x);
}

/**
 * Enhanced op() to support Bootstrap 5 Modal
 */
function op(x, y, url) {
    const modalEl = document.getElementById('bootstrapModal');
    if (modalEl) {
        const myModal = new bootstrap.Modal(modalEl);
        $('#modalContent').load(url, function() {
            myModal.show();
        });
    } else {
        // Fallback to original logic if bootstrap modal is not present
        $(x).fadeIn();
        if (y) $(y).fadeIn();
        if (y && url) $(y).load(url);
    }
}

function cl(x) {
    const modalEl = document.getElementById('bootstrapModal');
    if (modalEl && bootstrap.Modal.getInstance(modalEl)) {
        bootstrap.Modal.getInstance(modalEl).hide();
    } else {
        $(x).fadeOut();
    }
}
