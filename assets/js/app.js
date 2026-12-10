$(document).ready(function() {
    const video = $('#heroVideo')[0];
    if(video) {
        $('#toggleMute').on('click', function() {
            video.muted = !video.muted;
            $(this).html(video.muted ? '<i class="bi bi-volume-mute-fill"></i>' : '<i class="bi bi-volume-up-fill"></i>');
        });
    }

    let currentDailyRate = 0, currentMonthlyRate = 0;
    $('#programSelect').on('change', function() {
        const option = $(this).find(':selected');
        currentDailyRate = parseFloat(option.data('daily')) || 0;
        currentMonthlyRate = parseFloat(option.data('monthly')) || 0;
        if (['group-training', 'semi-personal', 'personal-trainer'].includes($(this).val())) {
            $('#trainerSelectContainer').removeClass('d-none');
        } else {
            $('#trainerSelectContainer').addClass('d-none');
        }
        calculatePrice();
    });

    $('.duration-pill').on('click', function() {
        $('.duration-pill').removeClass('active bg-volt text-obsidian').addClass('btn-outline-light');
        $(this).removeClass('btn-outline-light').addClass('active bg-volt text-obsidian');
        $('#durationDays').val($(this).data('days'));
        calculatePrice();
    });
    $('#durationDays').on('input', calculatePrice);

    function calculatePrice() {
        const days = parseInt($('#durationDays').val()) || 0;
        if (days === 0) { $('#priceDisplay').html('Rs. 0'); $('#savingsBadge').addClass('d-none'); return; }
        let total = 0, savings = 0, isMonthly = false;
        if (days >= 30) {
            const months = Math.floor(days / 30), extraDays = days % 30;
            total = (months * currentMonthlyRate) + (extraDays * currentDailyRate);
            savings = (days * currentDailyRate) - total;
            isMonthly = true;
        } else {
            total = days * currentDailyRate;
            savings = (30 * currentDailyRate) - currentMonthlyRate;
        }
        $('#priceDisplay').html(`Rs. ${total.toLocaleString()}`);
        if (isMonthly) {
            $('#savingsBadge').removeClass('d-none text-warning').addClass('text-success').html(`<i class="bi bi-check-circle-fill"></i> 1-MONTH DISCOUNT UNLOCKED — YOU SAVE Rs. ${savings.toLocaleString()}`);
        } else if (days > 0) {
            $('#savingsBadge').removeClass('d-none text-success').addClass('text-warning').html(`<i class="bi bi-lightbulb-fill"></i> Tip: Select 30 Days to unlock Monthly Rate and save Rs. ${savings.toLocaleString()}!`);
        } else { $('#savingsBadge').addClass('d-none'); }
    }

    $('#checkoutForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        $.ajax({
            url: 'api/checkout.php', type: 'POST', data: formData, processData: false, contentType: false,
            success: function(res) {
                if (res.status === 'success') { $('#checkoutModal').modal('hide'); generateQRPass(res.data); } 
                else { alert(res.message); }
            }
        });
    });

    function generateQRPass(data) {
        $('#passModal').modal('show');
        $('#passName').text(data.full_name); $('#passCode').text(data.member_code);
        $('#passProgram').text(data.program_name); $('#passDates').text(`${data.start_date} to ${data.end_date}`);
        $('#qrcode').empty();
        new QRCode(document.getElementById("qrcode"), { text: data.qr_token, width: 128, height: 128 });
    }

    if ($('#scannerResult').length) {
        $('#simulateScan').on('click', function() {
            const token = $('#scanInput').val();
            $.post('api/scan_qr.php', { qr_token: token }, function(res) {
                const isOk = res.status === 'success';
                const statusText = isOk ? res.message : res.message;
                $('#scannerResult').html(`
                    <div class="alert ${isOk ? 'alert-success' : 'alert-danger'} mt-3">
                        <h5 class="alert-heading brand-font">${statusText.replace(/_/g, ' ')}</h5>
                        <p class="mb-1">${res.data?.note || ''}</p>
                        <small class="text-muted">Member: ${res.data?.full_name || 'Unknown'} (${res.data?.member_code || 'N/A'})</small>
                    </div>`);
            }, 'json').fail(() => alert("Scan failed. Check API."));
        });
    }
});