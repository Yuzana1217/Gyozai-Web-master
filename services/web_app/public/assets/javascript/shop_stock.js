
$(function () {
    var baseNumber = $('.filter_base_name').val();
    var itemNumber = $('.filter_item_name').val();

    loadAchievementDatatable(baseNumber, itemNumber);
    loadInfoAchievements(baseNumber, itemNumber);
});

$('.filter_base_name, .filter_item_name').on('change', function () {
    var baseNumber = $('.filter_base_name').val();
    var itemNumber = $('.filter_item_name').val();

    $('.table-achievement').DataTable().destroy();

    loadAchievementDatatable(baseNumber, itemNumber);
    loadInfoAchievements(baseNumber, itemNumber);
});

function loadAchievementDatatable(baseNumber = '', itemNumber = '') {
    $('.table-achievement').DataTable({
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
            url: '/shop_stocks/list_data',
            data: {
                base_number: baseNumber,
                item_number: itemNumber
            }
        },
        columns: [
            { data: 'item_number', name: 'item_number' },
            { data: 'item_name', name: 'item_name' },
            { data: 'lot_number', name: 'lot_number' },
            { data: 'order_quantity', name: 'order_quantity' },
            { data: 'expired_date', name: 'expired_date' },
            { data: 'receive_completed_at', name: 'receive_completed_at' },
            {
                name: 'action',
                data: 'action',
                render: function (data) {
                    if (data.total_available_shops == 0) {
                        return '<div class="btn__store_table"></div>';
                    }
                    return '<div class="btn__store_table"><a href="shop_stocks/move?base_number=' + data['base_number']
                        + '&lot_number='+ data['lot_number'] + '&item_number='+ itemNumber
                        + '&item_name='+ data['item_name'] + '&base_name='+ data['base_name']
                        +'" class="gz--button-shipment-success button--square">' + '店舗間移動' + '</a></div>';
                }
            },
        ],
        'rowCallback': function(row, data, index){
            var today = new Date();

            if (new Date(data['expired_date']) < today) {
                $(row).find('td:nth-child(5)').css('color', 'red');
            }
        }
    });
}

function loadInfoAchievements(baseNumber = '', itemNumber = '') {
    $.ajax({
        url: '/shop_stocks/info_stocks',
        method: "GET",
        data: {
            base_number: baseNumber,
            item_number: itemNumber
        },
        dataType: "json",
        success: function (data) {
            $('.total-safety-stock').html(data.totalSafetyStocks);
            $('.total-order-quantity').html(data.totalOrderQuantity);
        }
    })
}

$('#all-sequential-number').click(function () {
    if ($('#all-sequential-number').prop('checked')) {
        $('.sequential_number').map(function() {
            $(this).prop('checked', true);
        });
    } else {
        $('.sequential_number').map(function() {
            $(this).prop('checked', false);
        });
    }
});

$('.sequential_number').click(function () {
    var checkAll = true;
    $('.sequential_number').map(function() {
        if ($(this).prop('checked') == false) {
            checkAll = false;
        }
    });

    $('#all-sequential-number').prop('checked', checkAll);
});

$('.btn-check-validate').on('click', function (e) {
    var lotNumber = $('.lot_number').html();
    var itemName = $("input[name='item_name']").val();
    var fromBaseName = $("input[name='from_base_name']").val();
    var toBaseName = $("select[name='to_base_number']").find('option:selected').html();
    var quantity = 0;

    $('.sequential_number').map(function() {
        if ($(this).prop('checked') == true) {
            quantity++;
        }
    });
    var text = 'ロット番号' + lotNumber + 'の' + itemName + 'を' + fromBaseName
        + 'から' + toBaseName + 'に' + quantity + '個店舗間移動します、よろしいですか？';

    if (quantity > 0) {
        $('.modal__move__item').text(text);
        $(".confirm__modal").modal('show');
    }
});
