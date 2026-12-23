// CIVITI main.js: menu mobile, bayangan navbar, pesan flash, dark mode, like ajax, preview.
document.addEventListener("DOMContentLoaded", function () {
    var navbar = document.getElementById("navbar");
    var nav = document.getElementById("nav");
    var btn = document.getElementById("menuBtn");

    function setMenu(buka) {
        nav.classList.toggle("is-open", buka);
        btn.setAttribute("aria-expanded", String(buka));
        btn.setAttribute("aria-label", buka ? "Tutup menu" : "Buka menu");
    }
    if (btn && nav) {
        btn.addEventListener("click", function () { setMenu(!nav.classList.contains("is-open")); });
        document.addEventListener("keydown", function (e) { if (e.key === "Escape") { setMenu(false); } });
    }

    if (navbar) {
        function cekScroll() { navbar.classList.toggle("is-scrolled", window.scrollY > 10); }
        window.addEventListener("scroll", cekScroll, { passive: true });
        cekScroll();
    }

    // Ganti Mode Gelap / Terang (Pilihan A: TI Cobalt & Amber Glow)
    var themeBtn = document.getElementById("themeBtn");
    if (themeBtn) {
        themeBtn.addEventListener("click", function () {
            var curr = document.documentElement.getAttribute("data-theme") || "light";
            var target = curr === "dark" ? "light" : "dark";
            document.documentElement.setAttribute("data-theme", target);
            localStorage.setItem("civiti-theme", target);
        });
    }

    // Pesan flash hilang sendiri setelah 5 detik
    var flash = document.querySelector(".flash");
    if (flash) { setTimeout(function () { flash.remove(); }, 5000); }
});

// === TAHAP 2: form daftar dan login ===
document.addEventListener("DOMContentLoaded", function () {
    // Tombol lihat/sembunyikan password
    document.querySelectorAll("[data-toggle-pw]").forEach(function (tombol) {
        tombol.addEventListener("click", function () {
            var input = document.getElementById(tombol.getAttribute("data-toggle-pw"));
            if (!input) return;
            var tampil = input.type === "password";
            input.type = tampil ? "text" : "password";
            tombol.textContent = tampil ? "Sembunyikan" : "Lihat";
        });
    });

    // Peringatan langsung jika konfirmasi password belum sama
    var p1 = document.getElementById("password");
    var p2 = document.getElementById("password2");
    var info = document.getElementById("pwInfo");
    if (p1 && p2 && info) {
        var cek = function () {
            info.textContent = (p2.value && p1.value !== p2.value) ? "Konfirmasi password belum sama." : "";
        };
        p1.addEventListener("input", cek);
        p2.addEventListener("input", cek);
    }
});

// === TAHAP 3: penghitung karakter bio ===
document.addEventListener("DOMContentLoaded", function () {
    var bio = document.getElementById("bio");
    var hitung = document.getElementById("bioCount");
    if (bio && hitung) {
        var perbarui = function () { hitung.textContent = bio.value.length; };
        bio.addEventListener("input", perbarui);
        perbarui();
    }
});

// === TAHAP 4A: form proyek (penghitung deskripsi, auto thumbnail YouTube, dan pratinjau gambar) ===
document.addEventListener("DOMContentLoaded", function () {
    var desk = document.getElementById("deskripsi");
    var hitung = document.getElementById("deskCount");
    if (desk && hitung) {
        var perbarui = function () { hitung.textContent = desk.value.length; };
        desk.addEventListener("input", perbarui);
        perbarui();
    }

    var file = document.getElementById("gambar");
    var tautan = document.getElementById("tautan");
    var prev = document.getElementById("preview");
    var info = document.getElementById("gambarInfo");

    function parseYouTubeId(url) {
        if (!url) return null;
        var m = url.match(/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i);
        return m ? m[1] : null;
    }

    function perbaruiPratinjauYouTube() {
        if (!prev || !tautan) return;
        // Jika ada file lokal yang dipilih user, biarkan pratinjau lokal
        if (file && file.files && file.files.length > 0) return;

        var ytid = parseYouTubeId(tautan.value);
        if (ytid) {
            prev.src = "https://img.youtube.com/vi/" + ytid + "/hqdefault.jpg";
            prev.hidden = false;
            if (info) info.textContent = "Otomatis menggunakan thumbnail YouTube.";
        }
    }

    if (tautan) {
        tautan.addEventListener("input", perbaruiPratinjauYouTube);
        tautan.addEventListener("change", perbaruiPratinjauYouTube);
    }

    if (file) {
        var dropzone = document.getElementById("gambarDropzone");
        var fn = document.getElementById("gambarFilename");

        file.addEventListener("change", function () {
            if (info) info.textContent = "";
            var f = file.files ? file.files[0] : null;
            if (fn) {
                if (f) {
                    fn.textContent = "📄 " + f.name;
                    fn.classList.add("has-file");
                } else {
                    fn.textContent = "";
                    fn.classList.remove("has-file");
                }
            }
            if (!f) {
                perbaruiPratinjauYouTube();
                return;
            }
            if (f.size > 2 * 1024 * 1024) {
                if (info) info.textContent = "Ukuran gambar maksimal 2 MB.";
                file.value = "";
                if (fn) { fn.textContent = ""; fn.classList.remove("has-file"); }
                return;
            }
            if (prev) {
                prev.src = URL.createObjectURL(f);
                prev.hidden = false;
            }
        });

        if (dropzone) {
            ["dragenter", "dragover"].forEach(function (eName) {
                dropzone.addEventListener(eName, function (e) {
                    e.preventDefault();
                    dropzone.classList.add("is-dragover");
                });
            });
            ["dragleave", "drop"].forEach(function (eName) {
                dropzone.addEventListener(eName, function (e) {
                    e.preventDefault();
                    dropzone.classList.remove("is-dragover");
                });
            });
            dropzone.addEventListener("drop", function (e) {
                if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                    file.files = e.dataTransfer.files;
                    var evt = new Event("change", { bubbles: true });
                    file.dispatchEvent(evt);
                }
            });
        }
    }

    // Handler untuk dropzone sertifikat (achievements.php)
    var certFile = document.getElementById("sertifikat");
    var certDropzone = document.getElementById("sertifikatDropzone");
    var certFn = document.getElementById("sertifikatFilename");
    if (certFile) {
        certFile.addEventListener("change", function () {
            var f = certFile.files ? certFile.files[0] : null;
            if (certFn) {
                if (f) {
                    certFn.textContent = "📄 " + f.name;
                    certFn.classList.add("has-file");
                } else {
                    certFn.textContent = "";
                    certFn.classList.remove("has-file");
                }
            }
        });
        if (certDropzone) {
            ["dragenter", "dragover"].forEach(function (eName) {
                certDropzone.addEventListener(eName, function (e) {
                    e.preventDefault();
                    certDropzone.classList.add("is-dragover");
                });
            });
            ["dragleave", "drop"].forEach(function (eName) {
                certDropzone.addEventListener(eName, function (e) {
                    e.preventDefault();
                    certDropzone.classList.remove("is-dragover");
                });
            });
            certDropzone.addEventListener("drop", function (e) {
                if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                    certFile.files = e.dataTransfer.files;
                    var evt = new Event("change", { bubbles: true });
                    certFile.dispatchEvent(evt);
                }
            });
        }
    }

    // Pratinjau Foto Profil
    var fotoInput = document.getElementById("foto");
    var avatarBox = document.getElementById("avatarBox");
    var fotoInfo = document.getElementById("fotoInfo");
    if (fotoInput && avatarBox) {
        fotoInput.addEventListener("change", function () {
            if (fotoInfo) fotoInfo.textContent = "";
            var f = fotoInput.files[0];
            if (!f) return;
            if (f.size > 2 * 1024 * 1024) {
                if (fotoInfo) fotoInfo.textContent = "Ukuran foto profil maksimal 2 MB.";
                fotoInput.value = "";
                return;
            }
            bukaCropFoto(f, fotoInput, avatarBox, fotoInfo);
        });
    }
});

// === KF-08: Interaksi Like Cepat via AJAX ===
document.addEventListener("submit", function (e) {
    var form = e.target;
    if (!form || !form.classList.contains("like-form")) return;

    e.preventDefault();
    var btn = form.querySelector("button[type='submit']");
    if (!btn || btn.disabled) return;

    btn.disabled = true;
    var formData = new FormData(form);

    fetch(form.action, {
        method: "POST",
        body: formData,
        headers: {
            "X-Requested-With": "XMLHttpRequest",
            "Accept": "application/json"
        }
    })
    .then(function (res) { return res.json(); })
    .then(function (data) {
        btn.disabled = false;
        if (!data.success) {
            if (data.pesan) {
                alert(data.pesan);
                window.location.href = "login.php";
            }
            return;
        }

        // Update tombol detail (btn-like)
        if (btn.classList.contains("btn-like")) {
            btn.classList.toggle("is-liked", data.liked);
            var icon = btn.querySelector(".like-icon");
            var count = btn.querySelector(".like-count");
            var label = btn.querySelector(".like-label");
            if (icon) icon.textContent = data.liked ? "♥" : "♡";
            if (count) count.textContent = data.count;
            if (label) label.textContent = data.liked ? "Disukai" : "Suka";
            btn.setAttribute("title", data.liked ? "Batal menyukai karya" : "Sukai karya ini");
        }

        // Update tombol pill (btn-like-pill pada card)
        if (btn.classList.contains("btn-like-pill")) {
            btn.classList.toggle("is-liked", data.liked);
            btn.innerHTML = (data.liked ? "♥ " : "♡ ") + data.count;
        }
    })
    .catch(function () {
        btn.disabled = false;
        form.submit();
    });
});

// === Crop Foto Profil: geser & zoom, hasil dipotong persegi 512x512 ===
function bukaCropFoto(file, fotoInput, avatarBox, fotoInfo) {
    var OUT = 512;
    var VIEW = Math.max(200, Math.min(280, window.innerWidth - 96));
    var srcUrl = URL.createObjectURL(file);
    var diterapkan = false;
    var pesan = function (teks) { if (fotoInfo) { fotoInfo.textContent = teks; } };

    // Browser lama tanpa <dialog>: pratinjau biasa tanpa crop
    if (typeof HTMLDialogElement !== "function") {
        avatarBox.innerHTML = '<img src="' + srcUrl + '" class="avatar avatar--img avatar--xl" alt="Pratinjau">';
        return;
    }

    var dialog = document.createElement("dialog");
    dialog.className = "konfirmasi crop-dialog";
    dialog.innerHTML =
        "<h2>Atur foto profil</h2>" +
        "<p class='crop__hint'>Geser foto untuk memilih bagian yang ditampilkan, lalu gunakan slider untuk memperbesar.</p>" +
        "<div class='crop__stage'><img class='crop__img' alt='Foto yang akan dipotong' draggable='false'><div class='crop__mask'></div></div>" +
        "<label class='crop__zoom'><span>Zoom</span><input type='range' min='1' max='3' step='0.01' value='1'></label>" +
        "<div class='konfirmasi__aksi'>" +
        "<button type='button' class='btn btn--ghost btn--small' data-batal>Batal</button>" +
        "<button type='button' class='btn btn--primary btn--small' data-terapkan disabled>Terapkan</button>" +
        "</div>";

    var stage = dialog.querySelector(".crop__stage");
    var img = dialog.querySelector(".crop__img");
    var slider = dialog.querySelector("input[type=range]");
    var btnOk = dialog.querySelector("[data-terapkan]");
    stage.style.width = VIEW + "px";
    stage.style.height = VIEW + "px";
    stage.tabIndex = 0;

    var nw = 0, nh = 0, minScale = 1, zoom = 1, posX = 0, posY = 0;

    function skala() { return minScale * zoom; }

    // Foto tidak boleh bergeser sampai ada area kosong di dalam bingkai.
    function batasi() {
        var s = skala();
        posX = Math.min(0, Math.max(VIEW - nw * s, posX));
        posY = Math.min(0, Math.max(VIEW - nh * s, posY));
    }

    function gambar() {
        batasi();
        var s = skala();
        img.style.width = nw * s + "px";
        img.style.height = nh * s + "px";
        img.style.left = posX + "px";
        img.style.top = posY + "px";
    }

    // Zoom berpusat di tengah bingkai.
    function setZoom(z) {
        z = Math.min(3, Math.max(1, z));
        var lama = skala();
        var cx = (VIEW / 2 - posX) / lama;
        var cy = (VIEW / 2 - posY) / lama;
        zoom = z;
        var baru = skala();
        posX = VIEW / 2 - cx * baru;
        posY = VIEW / 2 - cy * baru;
        slider.value = z;
        gambar();
    }

    img.onload = function () {
        nw = img.naturalWidth;
        nh = img.naturalHeight;
        minScale = VIEW / Math.min(nw, nh);
        zoom = 1;
        posX = (VIEW - nw * minScale) / 2;
        posY = (VIEW - nh * minScale) / 2;
        gambar();
        btnOk.disabled = false;
    };
    img.onerror = function () {
        pesan("Gambar tidak dapat dibaca. Coba pilih file lain.");
        dialog.close();
    };

    // Geser dengan mouse atau sentuhan
    var geser = null;
    stage.addEventListener("pointerdown", function (ev) {
        geser = { x: ev.clientX, y: ev.clientY, px: posX, py: posY };
        stage.setPointerCapture(ev.pointerId);
        stage.classList.add("is-dragging");
    });
    stage.addEventListener("pointermove", function (ev) {
        if (!geser) { return; }
        posX = geser.px + (ev.clientX - geser.x);
        posY = geser.py + (ev.clientY - geser.y);
        gambar();
    });
    function lepas() { geser = null; stage.classList.remove("is-dragging"); }
    stage.addEventListener("pointerup", lepas);
    stage.addEventListener("pointercancel", lepas);

    // Zoom dengan scroll mouse dan slider; geser dengan tombol panah
    stage.addEventListener("wheel", function (ev) {
        ev.preventDefault();
        setZoom(zoom + (ev.deltaY < 0 ? 0.1 : -0.1));
    }, { passive: false });
    slider.addEventListener("input", function () { setZoom(parseFloat(slider.value)); });
    stage.addEventListener("keydown", function (ev) {
        var langkah = { ArrowLeft: [10, 0], ArrowRight: [-10, 0], ArrowUp: [0, 10], ArrowDown: [0, -10] }[ev.key];
        if (!langkah) { return; }
        ev.preventDefault();
        posX += langkah[0];
        posY += langkah[1];
        gambar();
    });

    // Terapkan: potong bagian yang terlihat di bingkai menjadi gambar 512x512
    btnOk.addEventListener("click", function () {
        var s = skala();
        var canvas = document.createElement("canvas");
        canvas.width = OUT;
        canvas.height = OUT;
        var ctx = canvas.getContext("2d");
        ctx.fillStyle = "#ffffff";
        ctx.fillRect(0, 0, OUT, OUT);
        ctx.imageSmoothingQuality = "high";
        ctx.drawImage(img, -posX / s, -posY / s, VIEW / s, VIEW / s, 0, 0, OUT, OUT);

        canvas.toBlob(function (blob) {
            if (!blob) {
                pesan("Gagal memotong foto. Coba lagi.");
                dialog.close();
                return;
            }
            try {
                var hasil = new File([blob], "foto-profil.jpg", { type: "image/jpeg" });
                var dt = new DataTransfer();
                dt.items.add(hasil);
                fotoInput.files = dt.files;
            } catch (err) {
                pesan("Browser ini tidak mendukung pemotongan foto.");
                dialog.close();
                return;
            }
            avatarBox.innerHTML = '<img src="' + URL.createObjectURL(blob) + '" class="avatar avatar--img avatar--xl" alt="Pratinjau">';
            diterapkan = true;
            dialog.close();
        }, "image/jpeg", 0.92);
    });

    dialog.querySelector("[data-batal]").addEventListener("click", function () { dialog.close(); });
    dialog.addEventListener("close", function () {
        URL.revokeObjectURL(srcUrl);
        if (!diterapkan) { fotoInput.value = ""; }   // batal: tidak ada file yang terkirim
        dialog.remove();
    });

    document.body.appendChild(dialog);
    dialog.showModal();
    img.src = srcUrl;
}

// === Lightbox Foto Profil: klik foto untuk memperbesar ===
document.addEventListener("click", function (e) {
    var pemicu = e.target.closest ? e.target.closest("[data-zoom-src]") : null;
    if (!pemicu) { return; }
    e.preventDefault();

    var src = pemicu.getAttribute("data-zoom-src");
    var nama = pemicu.getAttribute("data-zoom-nama") || "";

    // Browser lama tanpa <dialog>: buka foto di tab baru
    if (typeof HTMLDialogElement !== "function") {
        window.open(src, "_blank", "noopener");
        return;
    }

    var dialog = document.createElement("dialog");
    dialog.className = "lightbox";
    dialog.innerHTML =
        "<button type='button' class='lightbox__close' aria-label='Tutup'>\u2715</button>" +
        "<figure class='lightbox__fig'><img class='lightbox__img' alt=''><figcaption class='lightbox__cap'></figcaption></figure>";

    var img = dialog.querySelector(".lightbox__img");
    img.src = src;
    img.alt = "Foto profil " + nama;
    dialog.querySelector(".lightbox__cap").textContent = nama;

    // Klik di luar foto atau pada tombol tutup menutup jendela
    dialog.addEventListener("click", function (ev) {
        if (ev.target !== img) { dialog.close(); }
    });
    dialog.addEventListener("close", function () {
        dialog.remove();
        pemicu.focus();   // kembalikan fokus keyboard ke foto
    });

    document.body.appendChild(dialog);
    dialog.showModal();
});

// === TAHAP 4B: dialog konfirmasi (form dengan atribut data-confirm) ===
document.addEventListener("submit", function (e) {
    var form = e.target;
    var pesan = form.getAttribute("data-confirm");
    if (!pesan) { return; }
    e.preventDefault();

    // Browser lama tanpa <dialog>: pakai konfirmasi bawaan
    if (typeof HTMLDialogElement !== "function") {
        if (window.confirm(pesan)) { form.submit(); }
        return;
    }

    var dialog = document.createElement("dialog");
    dialog.className = "konfirmasi";
    dialog.innerHTML =
        "<h2></h2><p class='konfirmasi__nama'></p><p class='konfirmasi__isi'></p>" +
        "<div class='konfirmasi__aksi'>" +
        "<button type='button' class='btn btn--ghost btn--small' data-batal>Batal</button>" +
        "<button type='button' class='btn btn--danger-solid btn--small' data-ya>Ya, lanjutkan</button>" +
        "</div>";
    dialog.querySelector("h2").textContent = form.getAttribute("data-confirm-title") || "Konfirmasi";
    dialog.querySelector(".konfirmasi__nama").textContent = form.getAttribute("data-confirm-nama") || "";
    dialog.querySelector(".konfirmasi__isi").textContent = pesan;

    document.body.appendChild(dialog);
    dialog.showModal();

    dialog.querySelector("[data-batal]").addEventListener("click", function () { dialog.close(); });
    dialog.querySelector("[data-ya]").addEventListener("click", function () { form.submit(); });
    dialog.addEventListener("close", function () { dialog.remove(); });
});
