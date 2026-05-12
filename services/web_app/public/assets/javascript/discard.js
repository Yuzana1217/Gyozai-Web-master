
$(function () {

    $('.table-receive-achievement').DataTable({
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
            url: '/discard/list_data',
        },
        columns: [
            { data: 'item_number', name: 'item_number' },
            { data: 'item_name', name: 'item_name' },
            { data: 'lot_number', name: 'lot_number' },
            { data: 'order_quantity', name: 'order_quantity' },
            { data: 'base_name', name: 'base_name' },
            { data: 'expired_date', name: 'expired_date' },
        ],
        'rowCallback': function(row, data, index){
            // if (data['discard_order_number'] != null) {
            //     $(row).find('td:nth-child(3)').css('color', 'red');
            // }
            if (data['expired_status']) {
                $(row).find('td:nth-child(6)').css('color', 'red');
            }
        }
    });
});

