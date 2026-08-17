<?php

require_once __DIR__ . '/../includes/database.php';


/*
|--------------------------------------------------------------------------
| Social Links
|--------------------------------------------------------------------------
*/

$stmtSocial = $pdo->query("
    SELECT *
    FROM social_links
    WHERE status = 1
    ORDER BY id ASC
");

$socialLinks = $stmtSocial->fetchAll(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| Contact Form
|--------------------------------------------------------------------------
*/

$contactSuccess = null;
$contactError   = null;

$old = [
    'nama' => '',
    'email' => '',
    'subject' => '',
    'pesan' => ''
];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {

    $nama    = trim($_POST['nama'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $pesan   = trim($_POST['pesan'] ?? '');

    $errors = [];


    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    if ($nama === '') {
        $errors[] = 'Nama wajib diisi.';
    }

    if (
        $email === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $errors[] = 'Email tidak valid.';
    }

    if ($subject === '') {
        $errors[] = 'Subjek wajib diisi.';
    }

    if ($pesan === '') {
        $errors[] = 'Pesan wajib diisi.';
    }


    /*
    |--------------------------------------------------------------------------
    | Save Message
    |--------------------------------------------------------------------------
    */

    if (empty($errors)) {

        try {

            $stmt = $pdo->prepare("
                INSERT INTO messages
                (
                    nama,
                    email,
                    subject,
                    pesan,
                    is_read,
                    ip_address
                )
                VALUES
                (
                    ?,
                    ?,
                    ?,
                    ?,
                    0,
                    ?
                )
            ");

            $stmt->execute([
                $nama,
                $email,
                $subject,
                $pesan,
                $_SERVER['REMOTE_ADDR'] ?? null
            ]);


            $contactSuccess =
                'Pesan berhasil dikirim. Terima kasih sudah menghubungi saya.';

            $old = [
                'nama' => '',
                'email' => '',
                'subject' => '',
                'pesan' => ''
            ];


        } catch (PDOException $e) {

            $contactError =
                'Terjadi kesalahan saat mengirim pesan.';
        }

    } else {

        $contactError = implode(' ', $errors);
    }

}

?>

<section
    id="contact"
    class="relative overflow-hidden py-20 sm:py-24 lg:py-28"
>

    <!-- Background decoration -->

    <div
        class="pointer-events-none absolute inset-0 -z-10 overflow-hidden"
        aria-hidden="true"
    >

        <div
            class="absolute -left-32 top-20 h-72 w-72 rounded-full bg-blue-100/50 blur-3xl"
        ></div>

        <div
            class="absolute -right-32 bottom-10 h-80 w-80 rounded-full bg-cyan-100/50 blur-3xl"
        ></div>

    </div>


    <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">


        <!-- HEADER -->

        <div class="mx-auto mb-12 max-w-2xl text-center">

            <span
                class="mb-3 inline-block text-xs font-bold uppercase tracking-[0.22em] text-blue-600 dark:text-blue-400"
            >
                Contact
            </span>

            <h2
                class="text-4xl font-extrabold tracking-tight  sm:text-5xl dark:text-white"
            >
                Hubungi
                <span
                    class="bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent"
                >
                    Saya
                </span>
            </h2>

            <div
                class="mx-auto mt-4 h-1 w-12 rounded-full bg-gradient-to-r from-blue-600 to-cyan-500"
            ></div>

            <p
                class="mx-auto mt-4 max-w-xl text-sm leading-7 sm:text-base text-slate-600"
            >
                Punya pertanyaan, ide, atau ingin berdiskusi mengenai project?
                Jangan ragu untuk menghubungi saya.
            </p>

        </div>


        <!-- CONTENT -->

        <div
            class="grid gap-6 lg:grid-cols-[0.9fr_1.4fr] lg:gap-8"
        >


            <!-- LEFT : CONTACT INFO -->

            <div
                class="rounded-3xl border border-slate-200/80 bg-white/80 p-6 shadow-[0_15px_45px_rgba(15,23,42,0.08)] backdrop-blur sm:p-8"
            >

                <div class="mb-7">

                    <h3
                        class="text-xl font-bold text-slate-900"
                    >
                        Mari Berdiskusi
                    </h3>

                    <p
                        class="mt-2 text-sm leading-6 text-slate-600"
                    >
                        Saya terbuka untuk diskusi mengenai website,
                        aplikasi, teknologi, maupun project digital lainnya.
                    </p>

                </div>


                <!-- CONTACT ITEMS -->

                <div class="space-y-4">


                    <!-- NAME -->

                    <div class="flex items-start gap-4">

                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600"
                        >

                            <i class="fa-solid fa-user"></i>

                        </div>

                        <div class="min-w-0">

                            <p
                                class="text-[10px] font-bold uppercase tracking-wider text-slate-600"
                            >
                                Nama
                            </p>

                            <p
                                class="mt-1 text-sm font-semibold text-slate-700"
                            >
                                Luhur Sutekno
                            </p>

                        </div>

                    </div>


                    <!-- EMAIL -->

                    <div class="flex items-start gap-4">

                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600"
                        >

                            <i class="fa-solid fa-envelope"></i>

                        </div>

                        <div class="min-w-0">

                            <p
                                class="text-[10px] font-bold uppercase tracking-wider text-slate-600"
                            >
                                Email
                            </p>

                            <a
                                href="mailto:luhursutekno@gmail.com"
                                class="mt-1 block truncate text-sm font-semibold text-slate-700 transition hover:text-blue-600"
                            >
                                luhursutekno0@gmail.com
                            </a>

                        </div>

                    </div>


                    <!-- WEBSITE -->

                    <div class="flex items-start gap-4">

                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-600"
                        >

                            <i class="fa-solid fa-globe"></i>

                        </div>

                        <div class="min-w-0">

                            <p
                                class="text-[10px] font-bold uppercase tracking-wider text-slate-600"
                            >
                                Website
                            </p>

                            <a
                                href="<?= BASE_URL ?>"
                                class="mt-1 block truncate text-sm font-semibold text-slate-700 transition hover:text-blue-600"
                            >
                                <?= rtrim(BASE_URL, '/') ?>
                            </a>

                        </div>

                    </div>


                    <!-- LOCATION -->

                    <div class="flex items-start gap-4">

                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600"
                        >

                            <i class="fa-solid fa-location-dot"></i>

                        </div>

                        <div class="min-w-0">

                            <p
                                class="text-[10px] font-bold uppercase tracking-wider text-slate-600"
                            >
                                Lokasi
                            </p>

                            <p
                                class="mt-1 text-sm font-semibold text-slate-700"
                            >
                                Indonesia
                            </p>

                        </div>

                    </div>

                </div>


                <!-- SOCIAL -->

                <?php if (!empty($socialLinks)): ?>

                    <div
                        class="mt-8 border-t border-slate-100 pt-6"
                    >

                        <p
                            class="mb-4 text-[10px] font-bold uppercase tracking-wider text-slate-600"
                        >
                            Social Media
                        </p>

                        <div class="flex flex-wrap gap-2">

                            <?php foreach ($socialLinks as $social): ?>

                                <?php
                                $icon = trim($social['icon'] ?? '');

                                if ($icon === '') {
                                    $icon = 'fa-solid fa-link';
                                }
                                ?>

                                <a
                                    href="<?= htmlspecialchars($social['url']); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="<?= htmlspecialchars($social['nama']); ?>"
                                    title="<?= htmlspecialchars($social['nama']); ?>"
                                    class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:-translate-y-1 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600"
                                >

                                    <i class="<?= htmlspecialchars($icon); ?>"></i>

                                </a>

                            <?php endforeach; ?>

                        </div>

                    </div>

                <?php endif; ?>

            </div>


            <!-- RIGHT : FORM -->

            <div
                class="rounded-3xl border border-slate-200/80 bg-white/80 p-6 shadow-[0_15px_45px_rgba(15,23,42,0.08)] backdrop-blur sm:p-8"
            >

                <form
                    method="POST"
                    action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>#contact"
                    class="space-y-5"
                >

                    <!-- Hidden action -->

                    <input
                        type="hidden"
                        name="contact_submit"
                        value="1"
                    >


                    <!-- NAME + EMAIL -->

                    <div class="grid gap-5 sm:grid-cols-2">

                        <div>

                            <label
                                for="contact-nama"
                                class="mb-2 block text-[11px] font-bold uppercase tracking-wide text-slate-600"
                            >
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                id="contact-nama"
                                name="nama"
                                required
                                maxlength="150"
                                value="<?= htmlspecialchars($old['nama']); ?>"
                                placeholder="Masukkan nama Anda"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                            >

                        </div>


                        <div>

                            <label
                                for="contact-email"
                                class="mb-2 block text-[11px] font-bold uppercase tracking-wide text-slate-600"
                            >
                                Email
                            </label>

                            <input
                                type="email"
                                id="contact-email"
                                name="email"
                                required
                                maxlength="150"
                                value="<?= htmlspecialchars($old['email']); ?>"
                                placeholder="nama@email.com"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                            >

                        </div>

                    </div>


                    <!-- SUBJECT -->

                    <div>

                        <label
                            for="contact-subject"
                            class="mb-2 block text-[11px] font-bold uppercase tracking-wide text-slate-600"
                        >
                            Subject
                        </label>

                        <input
                            type="text"
                            id="contact-subject"
                            name="subject"
                            required
                            maxlength="255"
                            value="<?= htmlspecialchars($old['subject']); ?>"
                            placeholder="Project Website / Riset Data"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        >

                    </div>


                    <!-- MESSAGE -->

                    <div>

                        <label
                            for="contact-pesan"
                            class="mb-2 block text-[11px] font-bold uppercase tracking-wide text-slate-600"
                        >
                            Pesan
                        </label>

                        <textarea
                            id="contact-pesan"
                            name="pesan"
                            required
                            rows="7"
                            placeholder="Tuliskan pesan atau kebutuhan project Anda..."
                            class="w-full resize-none rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm leading-6 text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        ><?= htmlspecialchars($old['pesan']); ?></textarea>

                    </div>


                    <!-- SUBMIT -->

                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-500/20 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-blue-500/25 active:translate-y-0"
                    >

                        <span>Kirim Pesan</span>

                        <i class="fa-solid fa-paper-plane text-xs"></i>

                    </button>

                </form>

            </div>

        </div>

    </div>

</section>


<?php if ($contactSuccess): ?>

<script>

document.addEventListener('DOMContentLoaded', function () {

    Swal.fire({
        icon: 'success',
        title: 'Pesan Terkirim!',
        text: <?= json_encode($contactSuccess); ?>,
        confirmButtonText: 'Oke',
        confirmButtonColor: '#2563EB'
    });

});

</script>

<?php endif; ?>


<?php if ($contactError): ?>

<script>

document.addEventListener('DOMContentLoaded', function () {

    Swal.fire({
        icon: 'error',
        title: 'Gagal Mengirim',
        text: <?= json_encode($contactError); ?>,
        confirmButtonText: 'Coba Lagi',
        confirmButtonColor: '#EF4444'
    });

});

</script>

<?php endif; ?>


<?php if (isset($_SESSION['contact_error'])): ?>

<script>

document.addEventListener('DOMContentLoaded', function () {

    if (typeof Swal !== 'undefined') {

        Swal.fire({
            icon: 'error',
            title: 'Gagal Mengirim',
            text: <?= json_encode($_SESSION['contact_error']); ?>,
            confirmButtonColor: '#EF4444'
        });

    }

});

</script>

<?php unset($_SESSION['contact_error']); ?>

<?php endif; ?>