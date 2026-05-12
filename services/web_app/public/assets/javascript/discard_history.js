var discardTable = $('.table-discard-achievement');

$(function () {
    loadDiscardAchievements();
});

$('.filter_discard_history').on('change', function () {
    loadDiscardAchievements();
});

$('.btn_previous_day').click(function () {
    updateFilterDate(-1);
    loadDiscardAchievements();
});

$('.btn_current_day').click(function () {
    updateFilterDate(null);
    loadDiscardAchievements();
});

$('.btn_next_day').click(function () {
    updateFilterDate(1);
    loadDiscardAchievements();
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

function loadDiscardAchievements() {
    discardTable.DataTable().destroy();
    let itemNumber = $('select[name=item_number]').val();
    let filterDate = $('input[name=start_date]').val();

    discardTable.DataTable({
        responsive: true,
        autoWidth: false,
        serverSide: true,
        searching: false,
        info: false,
        bLengthChange: false,
        bPaginate: false,
        language: {
            emptyTable: "テーブルにデータがありません",
        },
        ajax: {
            url: '/discard/list_histories',
            data: {
                item_number: itemNumber,
                date: filterDate
            }
        },
        columns: [
            { data: 'item_number', name: 'item_number' },
            { data: 'item_name', name: 'item_name' },
            { data: 'lot_number', name: 'lot_number' },
            { data: 'order_quantity', name: 'order_quantity' },
            { data: 'base_name', name: 'base_name' },
            { data: 'created_at', name: 'created_at' },
            { data: 'discard_reason', name: 'discard_reason' },
        ],
    });
}
