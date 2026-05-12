
$(function() {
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

$('.filter_delivery_type, .filter_item_number').on('change', function () {
    let deliveryStatus = $('select[name=delivery_status]').val();
    let itemNumber = $('select[name=item_number]').val();

    showTables(deliveryStatus, itemNumber);
});

function showTables() {
    let deliveryStatus = $('select[name=delivery_status]').val();
    let itemNumber = $('select[name=item_number]').val();
    let filterDate = $('input[name=start_date]').val();

    destroyTables();
    hideTables(deliveryStatus);

    if (deliveryStatus == 'delivery_orders') {
        deliveryOrders(deliveryStatus, itemNumber, filterDate);
    }
    if (deliveryStatus == 'send_achievements') {
        sendAchievements(deliveryStatus, itemNumber, filterDate);
    }
    if (deliveryStatus == 'receive_achievements') {
        receiveAchievements(deliveryStatus, itemNumber, filterDate);
    }
}

function destroyTables() {
    $('#delivery_orders').DataTable().destroy();
    $('#send_achievements').DataTable().destroy();
    $('#receive_achievements').DataTable().destroy();
}

function hideTables(deliveryStatus) {
    $('.table-delivery').each(function () {
        if ($(this).attr('id') === deliveryStatus) {
            $(this).removeClass('hidden_table');
        } else {
            $(this).addClass('hidden_table');
        }
    });
}

function deliveryOrders(deliveryStatus, itemNumber, filterDate) {
    $('#delivery_orders').DataTable({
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
            url: '/deliveries/list_data_deliveries',
            data: {
                item_number: itemNumber,
                date: filterDate,
            }
        },
        columns: [
            { data: 'item_number', name: 'item_number' },
            { data: 'item_name', name: 'item_name', class:'item_name' },
            { data: 'lot_number', name: 'lot_number' },
            { data: 'order_quantity', name: 'order_quantity' },
            { data: 'base_name', name: 'base_name' },
            { data: 'ordered_at', name: 'ordered_at' },
            { data: 'read_at', name: 'read_at' },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false,
                render: function (data) {
                    return '<div class="text-right">'
                        + '<input value="' + data +'" hidden>'
                        + '<input value="' + itemNumber +'" hidden>'
                        + '<input value="' + deliveryStatus +'" hidden>'
                        + '<button type="button" class="gz--button-delete-danger btn_discard" onclick="submitForm(this)">'
                        + '取消' + '</button></div>';
                }
            }
        ]
    });
}

function sendAchievements(deliveryStatus, itemNumber, filterDate) {
    $('#send_achievements').DataTable({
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
            url: '/deliveries/list_data_send',
            data: {
                item_number: itemNumber,
                date: filterDate,
            }
        },
        columns: [
            { data: 'item_number', name: 'item_number' },
            { data: 'item_name', name: 'item_name', class:'item_name' },
            { data: 'lot_number', name: 'lot_number' },
            { data: 'order_quantity', name: 'order_quantity' },
            { data: 'base_name', name: 'base_name' },
            { data: 'send_completed_at', name: 'send_completed_at' },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false,
                render: function (data) {
                    return '<div class="text-right">'
                        + '<input value="' + data +'" hidden>'
                        + '<input value="' + itemNumber +'" hidden>'
                        + '<input value="' + deliveryStatus +'" hidden>'
                        + '<button type="button" class="gz--button-delete-danger btn_discard" onclick="submitForm(this)">'
                        + '取消' + '</button></div>';
                }
            }
        ]
    });
}

function receiveAchievements(deliveryStatus, itemNumber, filterDate) {
    $('#receive_achievements').DataTable({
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
            url: '/deliveries/list_data_sent',
            data: {
                item_number: itemNumber,
                date: filterDate,
            }
        },
        columns: [
            { data: 'item_number', name: 'item_number' },
            { data: 'item_name', name: 'item_name', class:'item_name' },
            { data: 'lot_number', name: 'lot_number' },
            { data: 'order_quantity', name: 'order_quantity' },
            { data: 'base_name', name: 'base_name' },
            { data: 'receive_completed_at', name: 'receive_completed_at' },
        ]
    });
}

function submitForm(e){
    let btnDelete = $(e).parent().find('input');
    $(btnDelete[0]).attr('name', 'delivery_order_number');
    $(btnDelete[1]).attr('name', 'item_number');
    $(btnDelete[2]).attr('name', 'status');

    $('.confirm__modal').modal('show');
}

$('.btn-confirm-delete').on('click', function () {
    $('#delete_achievement').submit();
});
