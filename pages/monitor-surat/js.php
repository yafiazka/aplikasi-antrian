<!-- Get API Key -> https://responsivevoice.org/ -->
<script src="assets/vendor/js/responsivevoice.js" type="text/javascript"></script>

<script>
    var suratCode = '<?= $surat_queue['code_antrian'] ?>';
    $(document).ready(function() {
        // buat variabel untuk menampilkan audio bell antrian
        var bell = document.getElementById('tingtung');
        var queuePanggil = [];
        var currentPanggil = 0;
        var isPlay = false;

        // Get antrian sekarang
        const get_antrian = () => $.ajax({
            url: 'pages/panggilan/action.php',
            method: 'GET',
            data: {
                type: 'get_antrian_sekarang'
            },
            async: false,
            cache: false,
            dataType: 'json',
            success: function(result) {
                if (result.success == true) {
                    if (result.data.length > 0) {
                        let foundSurat = false;
                        result.data.forEach(function(element, index) {
                            if (element.code_antrian.toLowerCase() === suratCode.toLowerCase()) {
                                $('#code-antrian-' + element.code_antrian.toLowerCase()).html(element.code_antrian + element.no_antrian).fadeIn('slow');
                                foundSurat = true;
                            }
                        });
                        if (!foundSurat) {
                            $('#code-antrian-' + suratCode.toLowerCase()).html('-');
                        }
                    } else {
                        $('#code-antrian-' + suratCode.toLowerCase()).html('-');
                        $("#antrian-sekarang").html('-');
                        $(".namaLoketMonitor").html('-');
                    }
                }
            }
        });

        const checkQueuePanggil = (key, arrayOfQueue) => {
            var result = false;
            for (let i = 0; i < arrayOfQueue.length; i++) {
                if (arrayOfQueue[i].id === key) {
                    result = true;
                }
            }

            return result;
        }

        const get_panggilan = () => {
            $.ajax({
                url: 'pages/monitor/action.php',
                method: 'POST',
                data: {
                    type: 'get_panggilan'
                },
                async: false,
                cache: false,
                dataType: 'json',
                success: function(result) {
                    if (result.success == true) {
                        if (result.data.length > 0) {
                            result.data.forEach(function(element, index) {
                                // Only process if it starts with the surat code
                                if (suratCode === '' || element.antrian.toUpperCase().indexOf(suratCode.toUpperCase()) !== 0) {
                                    return;
                                }
                                if (checkQueuePanggil(element.id, queuePanggil)) {
                                    return;
                                }
                                queuePanggil.push(element);
                                delete_panggilan(element.id);
                                if (!isPlay) {
                                    panggilAntrian();
                                }
                            });
                        }
                    }
                }
            });
        };

        const delete_panggilan = (id) => {
            $.ajax({
                url: 'pages/monitor/action.php',
                method: 'POST',
                data: {
                    type: 'delete_panggilan',
                    id: id
                },
                async: false,
                cache: false,
                dataType: 'json',
                success: function(result) {
                    console.log(result.message);
                }
            });
        }

        get_antrian();
        get_panggilan();
        // auto reload data antrian setiap 1 detik untuk menampilkan data secara realtime
        setInterval(function() {
            get_antrian();
            get_panggilan();
        }, 1000);

        function playTTS(text, callback) {
            var url = "https://translate.google.com/translate_tts?ie=UTF-8&tl=id&client=tw-ob&q=" + encodeURIComponent(text);
            var audio = new Audio(url);
            audio.play().catch(function(error) {
                console.log("Audio play failed, falling back to responsiveVoice:", error);
                responsiveVoice.speak(text, "Indonesian Female", {
                    rate: 0.9,
                    pitch: 1,
                    volume: 1,
                    onend: callback
                });
            });
            audio.onended = function() {
                if (callback) callback();
            };
        }

        function panggilAntrian() {
            if (queuePanggil.length > 0) {
                queuePanggil.forEach((value, index) => {
                    if (!isPlay) {
                        isPlay = true;
                        $("#antrian-sekarang").html(value.antrian);
                        $(".namaLoketMonitor").html(value.loket.toUpperCase());
                        // mainkan suara bell antrian
                        bell.currentTime = 0;
                        bell.pause();
                        bell.play();

                        // set delay antara suara bell dengan suara nomor antrian
                        durasi_bell = bell.duration * 770;

                        // mainkan suara nomor antrian
                        setTimeout(function() {
                            let no_antrian = value.antrian
                            let format_no_antrian = no_antrian[0] + ", " + no_antrian.slice(1)
                            playTTS("Nomor Antrian, " + format_no_antrian + ", menuju, " + value.loket, () => {
                                queuePanggil.splice(index, 1);
                                isPlay = false;
                                if (queuePanggil.length > 0) {
                                    panggilAntrian();
                                }
                            });
                        }, durasi_bell);
                    }
                });
            }
        }
    });
</script>

<script>
    jam();

    // Fungsi jam realtime
    function jam() {
        var e = document.getElementById("time"),
            d = new Date(),
            h,
            m,
            s;
        h = d.getHours();
        m = set(d.getMinutes());
        s = set(d.getSeconds());

        e.innerHTML = h + ":" + m + ":" + s;

        setTimeout("jam()", 1000);
    }

    function set(e) {
        e = e < 10 ? "0" + e : e;
        return e;
    }
</script>
