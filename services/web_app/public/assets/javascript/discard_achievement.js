
$(function () {
    selectLotNumber();
});

$('.filter_discard_achievement').on('change', function () {
    selectLotNumber();
});

function selectLotNumber() {
    var productionAchievement = $('select[name=production_order_number]').val().split('_');
    var productionDate = productionAchievement[0];
    var serialNumber = productionAchievement[1];
    var baseNumber = productionAchievement[2];


    $('.table-discard-achievement').DataTable().destroy();
    
    setInputValue(productionDate, serialNumber, baseNumber);
    loadAchievements(productionDate, serialNumber, baseNumber);
}

function setInputValue(productionDate, serialNumber, baseNumber) {
    $('input[name=production_date]').val(productionDate);
    $('input[name=serial_number]').val(serialNumber);
    $('input[name=base_number]').val(baseNumber);
}

function loadAchievements(productionDate, serialNumber, baseNumber) {
    $('.table-discard-achievement').DataTable({
        responsive: true,
        autoWidth: false,
        serverSide: true,
        searching: false,
        info: false,
        bLengthChange: false,
        bPaginate: false,
        language: {
            'emptyTable': 'テーブルにデータがありません',
        },
        ajax: {
            url: '/discard/list_shop_stocks',
            data: {
                production_date: productionDate,
                serial_number: serialNumber,
                base_number: baseNumber,
            }
        },
        columns: [
            { data: 'base_name', name: 'base_name' },
            { data: 'store_quantity', name: 'store_quantity' },
        ],
    });
}

$('.btn-check-validate').on('click', function () {
    $(".confirm__modal").modal('show');
});
