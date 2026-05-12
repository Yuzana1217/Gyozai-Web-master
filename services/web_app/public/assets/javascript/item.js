
$(function () {

    $('.table-list-items').DataTable({
        responsive: true,
        autoWidth: false,
        serverSide: true,
        searching: false,
        info: false,
        bLengthChange: false,
        bPaginate: false,
        language: {
            "emptyTable": "テーブルにデータがありません"
        },
        ajax: {
            url: '/items/list_data',
        },
        columns: [
            { data: 'item_number', name: 'item_number' },
            { data: 'item_name', name: 'item_name' },
            { data: 'freshness_days', name: 'freshness_days' },
            { data: 'weight', name: 'weight' },
            { data: 'package_per_lot', name: 'package_per_lot' },
            { data: 'in_stock', name: 'in_stock' },
            {
                name: 'action',
                data: 'action',
                orderable: false,
                render: function (data) {
                    var itemButton = '<div><a href="/items/detail?item_number='+ data.item_number
                        + '" class="gz--button-detail-warning button--square">詳細</a></div>'
                        + '<div class="ml-3"><a href="/items/edit?item_number='+ data.item_number
                        + '" class="gz--button-detail-primary button--square">編集</a></div>';
                    itemButton = data.in_stock === 'あり'
                        ? itemButton + '<div class="ml-3" style="width: 72px"></div>'
                        : itemButton + '<div class="ml-3"><a href="/items/delete?item_number='+ data.item_number
                        + '" class="gz--button-delete-danger button--square delete-item-confirm">削除</a></div>';

                    return '<div class="item_button d-flex w-100"><div class="mr-auto"></div>' + itemButton + '</div>';
                }
            }
        ],
    });
});

$("input[name='item_number']").on('change', function(event) {
    $(this).closest('ul')
        .find('.form-error')
        .attr("hidden",true);
});

$(window).keydown(function(event){
    if(event.keyCode == 13) {
        event.preventDefault();
        showModal();

        return false;
    }
});

$('.btn-check-validate').on('click', function (e) {
    showModal();
});

function showModal()
{
    var itemNumber = $("input[name='item_number']");
    var itemName = $("input[name='item_name']");
    var freshness_days = $("input[name='freshness_days']");
    var weight = $("input[name='weight']");
    var package_per_lot = $("input[name='package_per_lot']");
    var checkInput = true;

    if (itemNumber.val() == '') {
        checkInput = alertError(itemNumber, true);
    } else {
        alertError(itemNumber, false);
    }
    if (itemName.val() == '') {
        checkInput = alertError(itemName, true);
    } else {
        alertError(itemName, false);
    }
    if (freshness_days.val() < 1) {
        checkInput = alertError(freshness_days, true);
    } else {
        alertError(freshness_days, false);
    }
    if (weight.val() < 1) {
        checkInput = alertError(weight, true);
    } else {
        alertError(weight, false);
    }
    if (package_per_lot.val() < 1) {
        checkInput = alertError(package_per_lot, true);
    } else {
        alertError(package_per_lot, false);
    }

    $('.input_safety_stock').each(function() {
        if ($(this).val() < 0) {
            checkInput = alertError($(this), true);
        } else {
            alertError($(this), false);
        }
    });

    if (checkInput == true) {
        $('.modal__item__name').text(itemName.val());
        $('.confirm__modal').modal('show');
    }
}

function alertError(e, status)
{
    if (status) {
        e.addClass('item_input__error');

        return false;
    }
    e.removeClass('item_input__error');
}

$('.btn_item_submit').on('click', function () {
    $('.confirm__modal').modal('hide');
});

$(document).on("click", '.delete-item-confirm', function (e) {
    e.preventDefault();
    $(".confirm__modal").modal('show');

    var location = $(this).attr("href");
    var text = $(this)
        .closest("tr")
        .find("td:nth-child(2)")
        .text();

    $(".modal__item__name").text(text);

    $(".btn-confirm-delete").attr("data-url-del", location);
});

$(".btn-confirm-delete").on("click", function () {
    var location = $(this).attr("data-url-del");
    window.location = location;
});
