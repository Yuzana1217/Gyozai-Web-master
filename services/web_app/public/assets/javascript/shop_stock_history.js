var receiveTable = $('.table-receive-achievement-history');
var openTable = $('.table-open-achievement-history');
var discardTable = $('.table-discard-achievement-history');
var vaDiscardTable = $('.table-vat-discard-achievement-history');
var moveTable = $('.table-move-achievement-history');
var emptyTable = 'テーブルにデータがありません';

var tableElements = [receiveTable, openTable, discardTable, vaDiscardTable,  moveTable];

$(function () {
    showTables();
});


$('.btn_previous_day').click(function () {
    updateFilterDate(-1);
    showTables();
});

$('.btn_current_day').click(function () {
    updateFilterDate(null);
    showTables();
});

$('.btn_next_day').click(function () {
    updateFilterDate(1);
    showTables();
});

function updateFilterDate(subDay) {
    let newDate;
    if (subDay === null) {
        newDate = new Date();
    } else {
        let oldDate = new Date($('input[name=start_date]').val());
        newDate = new Date(oldDate.setDate(oldDate.getDate() + subDay));
    }

    let day = ("0" + newDate.getDate()).slice(-2);
    let month = ("0" + (newDate.getMonth() + 1)).slice(-2);
    let year = newDate.getFullYear();

    $('input[name=start_date]').val(year + '-' + month + '-' + day);
    $('.show__current__date').html(year + '年 ' + month + '月 ' + day + '日');

}

function destroyTables() {
    tableElements.forEach(function (element) {
        element.DataTable().destroy();
    });
}

function hiddenTables(typeNumber) {
    tableElements.forEach(function (element, index) {
        if (index == typeNumber) {
            element.removeClass('hidden_table');
        } else {
            element.addClass('hidden_table');
        }
    });
}

function showTables() {
    let typeNumber = $('.filter_history_type').val();
    let itemNumber = $('.filter_item_number').val();
    let baseNumber = $('.filter_base_number').val();
    let filterDate = $('input[name=start_date]').val();

    destroyTables();
    hiddenTables(typeNumber);

    switch(typeNumber) {
        case '0':
            loadReceiveAchievementHistory(baseNumber, itemNumber, filterDate);
            break;
        case '1':
            loadOpenAchievementHistory(baseNumber, itemNumber, filterDate);
            break;
        case '2':
            loadDiscardAchievementHistory(baseNumber, itemNumber, filterDate);
            break;
        case '3':
            loadVatDiscardAchievementHistory(baseNumber, itemNumber, filterDate);
            break;
        case '4':
            loadMoveAchievementHistory(baseNumber, itemNumber, filterDate);
            break;
    }
}

$('.filter_base_number, .filter_history_type, .filter_item_number').on('change', function () {
    showTables();
});

function loadReceiveAchievementHistory(baseNumber, itemNumber, filterDate) {
    receiveTable.DataTable({
        responsive: true,
        autoWidth: false,
        serverSide: true,
        searching: false,
        info: false,
        bLengthChange: false,
        bPaginate: false,
        language: {
            "emptyTable": emptyTable
        },
        ajax: {
            url: 'histories/receive',
            data: {
                base_number: baseNumber,
                item_number: itemNumber,
                filter_date: filterDate
            }
        },
        columns: [
            { data: 'item_number', name: 'item_number' },
            { data: 'item_name', name: 'item_name' },
            { data: 'lot_number', name: 'lot_number' },
            { data: 'order_quantity', name: 'order_quantity' },
            { data: 'receive_completed_at', name: 'receive_completed_at' },
        ],
    });
}

function loadOpenAchievementHistory(baseNumber, itemNumber, filterDate) {
    openTable.DataTable({
        responsive: true,
        autoWidth: false,
        serverSide: true,
        searching: false,
        info: false,
        bLengthChange: false,
        bPaginate: false,
        language: {
            "emptyTable": emptyTable
        },
        ajax: {
            url: 'histories/open',
            data: {
                base_number: baseNumber,
                item_number: itemNumber,
                filter_date: filterDate
            }
        },
        columns: [
            { data: 'item_number', name: 'item_number' },
            { data: 'item_name', name: 'item_name' },
            { data: 'lot_number', name: 'lot_number' },
            { data: 'order_quantity', name: 'order_quantity' },
            { data: 'created_at', name: 'created_at' },
        ],
    });
}

function loadDiscardAchievementHistory(baseNumber, itemNumber, filterDate) {
    discardTable.DataTable({
        responsive: true,
        autoWidth: false,
        serverSide: true,
        searching: false,
        info: false,
        bLengthChange: false,
        bPaginate: false,
        language: {
            "emptyTable": emptyTable
        },
        ajax: {
            url: 'histories/discard',
            data: {
                base_number: baseNumber,
                item_number: itemNumber,
                filter_date: filterDate
            }
        },
        columns: [
            { data: 'item_number', name: 'item_number' },
            { data: 'item_name', name: 'item_name' },
            { data: 'lot_number', name: 'lot_number' },
            { data: 'order_quantity', name: 'order_quantity' },
            { data: 'created_at', name: 'created_at' },
            { data: 'discard_reason', name: 'discard_reason' },
        ],
    });
}

function loadVatDiscardAchievementHistory(baseNumber, itemNumber, filterDate) {
    vaDiscardTable.DataTable({
        responsive: true,
        autoWidth: false,
        serverSide: true,
        searching: false,
        info: false,
        bLengthChange: false,
        bPaginate: false,
        language: {
            "emptyTable": emptyTable
        },
        ajax: {
            url: 'histories/vat_discard',
            data: {
                base_number: baseNumber,
                item_number: itemNumber,
                filter_date: filterDate
            }
        },
        columns: [
            { data: 'item_number', name: 'item_number' },
            { data: 'item_name', name: 'item_name' },
            { data: 'vat_discard_quantity', name: 'vat_discard_quantity' },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', name: 'action' },
        ],
    });
}

function loadMoveAchievementHistory(baseNumber, itemNumber, filterDate) {
    moveTable.DataTable({
        responsive: true,
        autoWidth: false,
        serverSide: true,
        searching: false,
        info: false,
        bLengthChange: false,
        bPaginate: false,
        language: {
            "emptyTable": emptyTable
        },
        ajax: {
            url: 'histories/move',
            data: {
                base_number: baseNumber,
                item_number: itemNumber,
                filter_date: filterDate
            }
        },
        columns: [
            { data: 'item_number', name: 'item_number' },
            { data: 'item_name', name: 'item_name' },
            { data: 'individual_number', name: 'individual_number' },
            { data: 'from_base_name', name: 'from_base_name' },
            { data: 'to_base_name', name: 'to_base_name' },
            { data: 'created_at', name: 'created_at' },
        ],
    });
}

function showEditVatDiscardModal(vatDiscardNumber, vatDiscardQuantity) {
    $('input[name="vat_discard_number"]').val(vatDiscardNumber);
    $('input[name="vat_discard_quantity"]').val(vatDiscardQuantity);
    $('#editVatDiscardModal').modal('show');
}

function submitEditVatDiscard() {
    $.ajax({
        method: 'POST',
        url: '/shop_stocks/update/vat_discard',
        dataType: 'json',
        data: {
            '_token' : $('input[name="_token"]').val(),
            'vat_discard_number' : $('input[name="vat_discard_number"]').val(),
            'vat_discard_quantity' : $('input[name="vat_discard_quantity"]').val()
        }
    }).done(function (ajaxReturnData) {
        let typeNumber = $('.filter_history_type').val();
        let itemNumber = $('.filter_item_number').val();
        let baseNumber = $('.filter_base_number').val();
        let filterDate = $('input[name=start_date]').val();

        destroyTables();
        hiddenTables(typeNumber);
        loadVatDiscardAchievementHistory(baseNumber, itemNumber, filterDate);

        new Noty({
            text: ajaxReturnData.success,
            type: 'success',
            theme: 'metroui',
            layout: 'topRight',
            timeout: 5000,
            progressBar: true,
            animation   : {
                open : 'animated bounceInRight',
                close: 'animated bounceOutRight'
            }
        }).show();
    }).fail(function (ajaxReturnData) {
        if(typeof(ajaxReturnData.responseJSON.error) === 'string') {
            new Noty({
                text: ajaxReturnData.responseJSON.error,
                type: 'error',
                theme: 'metroui',
                layout: 'topRight',
                timeout: 5000,
                progressBar: true,
                animation   : {
                    open : 'animated bounceInRight',
                    close: 'animated bounceOutRight'
                }
            }).show();
        }
    }).always(function () {
        $('#editVatDiscardModal').modal('hide');
    });
}
