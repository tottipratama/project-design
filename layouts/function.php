<?php
function fresh_consultant_enqueue_assets() {
    $style_path = get_theme_file_path('/assets/css/style.css');
    $script_path = get_theme_file_path('/assets/js/script.js');

    wp_enqueue_style(
        'fresh-consultant-style',
        get_theme_file_uri('/assets/css/style.css'),
        array(),
        filemtime($style_path)
    );

    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css',
        array(),
        '6.7.2'
    );

    wp_enqueue_script(
        'fresh-consultant-script',
        get_theme_file_uri('/assets/js/script.js'),
        array(),
        filemtime($script_path),
        true
    );

    if (is_page_template('pendaftaran.php')) {
        $registration_script_path = get_theme_file_path('/assets/js/pendaftaran.js');

        wp_enqueue_script(
            'fresh-consultant-registration',
            get_theme_file_uri('/assets/js/pendaftaran.js'),
            array('fresh-consultant-script'),
            filemtime($registration_script_path),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'fresh_consultant_enqueue_assets');

function fresh_consultant_page_url($slug) {
    $page = get_page_by_path($slug, OBJECT, 'page');

    return $page ? get_permalink($page) : home_url('/' . trim($slug, '/') . '/');
}

function fresh_consultant_create_pages() {
    if (get_option('fresh_consultant_pages_initialized')) {
        return;
    }

    $pages = array(
        'tentang-kami' => array(
            'title'    => 'Tentang Kami',
            'template' => 'tentangkami.php',
        ),
        'pelatihan' => array(
            'title'    => 'Program Pelatihan',
            'template' => 'pelatihan.php',
        ),
        'pendaftaran' => array(
            'title'    => 'Pendaftaran Pelatihan',
            'template' => 'pendaftaran.php',
        ),
        'artikel' => array(
            'title'    => 'Artikel',
            'template' => 'artikel.php',
        ),
        'aktivitas' => array(
            'title'    => 'Aktivitas',
            'template' => 'aktivitas.php',
        ),
        'beranda' => array(
            'title'    => 'Detail Pelatihan TKBT',
            'template' => 'beranda.php',
        ),
    );

    $failed = false;

    foreach ($pages as $slug => $page_data) {
        $page = get_page_by_path($slug, OBJECT, 'page');

        if (!$page) {
            $page_id = wp_insert_post(
                array(
                    'post_type'   => 'page',
                    'post_status' => 'publish',
                    'post_title'  => $page_data['title'],
                    'post_name'   => $slug,
                ),
                true
            );

            if (is_wp_error($page_id)) {
                error_log('Fresh Consultant: unable to create page "' . $slug . '": ' . $page_id->get_error_message());
                $failed = true;
                continue;
            }

            $page = get_post($page_id);
        }

        if ($page && !get_page_template_slug($page->ID)) {
            update_post_meta($page->ID, '_wp_page_template', $page_data['template']);
        }
    }

    if (!$failed) {
        update_option('fresh_consultant_pages_initialized', 1);
    }
}
add_action('init', 'fresh_consultant_create_pages', 20);

function fresh_consultant_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'beranda-page';
        return $classes;
    }

    $template_classes = array(
        'beranda.php'     => 'beranda-page',
        'pendaftaran.php' => 'registration-form-page',
        'tentangkami.php' => 'company-page',
        'artikel.php'     => 'articles-list-page',
        'aktivitas.php'   => 'activities-list-page',
    );

    $template = is_page() ? get_page_template_slug() : '';

    if (isset($template_classes[$template])) {
        $classes[] = $template_classes[$template];
    }

    return $classes;
}
add_filter('body_class', 'fresh_consultant_body_classes');

function fresh_consultant_register_registration_post_type() {
    $labels = array(
        'name'          => 'Pendaftaran Pelatihan',
        'singular_name' => 'Pendaftaran',
        'menu_name'     => 'Pendaftaran',
        'edit_item'     => 'Lihat Pendaftaran',
        'view_item'     => 'Lihat Pendaftaran',
        'search_items'  => 'Cari Pendaftaran',
        'not_found'     => 'Belum ada pendaftaran.',
    );

    register_post_type(
        'fresh_reg',
        array(
            'labels'          => $labels,
            'public'          => false,
            'show_ui'         => true,
            'show_in_menu'    => true,
            'show_in_rest'    => false,
            'supports'        => array('title'),
            'capability_type' => 'post',
            'map_meta_cap'    => true,
        )
    );
}
add_action('init', 'fresh_consultant_register_registration_post_type', 5);

function fresh_consultant_add_registration_meta_box() {
    add_meta_box(
        'fresh-registration-details',
        'Data Pendaftaran',
        'fresh_consultant_render_registration_meta_box',
        'fresh_reg',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes_fresh_reg', 'fresh_consultant_add_registration_meta_box');

function fresh_consultant_render_registration_meta_box($post) {
    $fields = array(
        '_fresh_reg_judul_pelatihan' => 'Judul Pelatihan',
        '_fresh_reg_jumlah_peserta' => 'Jumlah Peserta',
        '_fresh_reg_nama_perusahaan' => 'Nama Perusahaan',
        '_fresh_reg_nama_pemohon'    => 'Nama Pemohon',
        '_fresh_reg_jabatan'         => 'Jabatan',
        '_fresh_reg_email_pemohon'   => 'Email',
        '_fresh_reg_telepon_pemohon' => 'Nomor Telepon',
        '_fresh_reg_pesan'           => 'Pesan',
    );

    echo '<table class="widefat striped"><tbody>';

    foreach ($fields as $meta_key => $label) {
        $value = get_post_meta($post->ID, $meta_key, true);

        echo '<tr><th scope="row">' . esc_html($label) . '</th><td>';
        echo esc_html($value !== '' ? $value : '—');
        echo '</td></tr>';
    }

    echo '</tbody></table>';
}

function fresh_consultant_registration_post_value($key) {
    if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
        return '';
    }

    return sanitize_text_field(wp_unslash($_POST[$key]));
}

function fresh_consultant_handle_registration_submission() {
    if (!isset($_SERVER['REQUEST_METHOD']) || 'POST' !== $_SERVER['REQUEST_METHOD']) {
        wp_die('Permintaan pendaftaran tidak valid.', '', array('response' => 405));
    }

    $source = fresh_consultant_registration_post_value('registration_source');

    if ($source === 'beranda') {
        check_admin_referer('fc_training_registration', 'fc_registration_nonce');
    } elseif ($source === 'pendaftaran') {
        check_admin_referer('fresh_training_registration', 'fresh_training_nonce');
    } else {
        wp_die('Sumber pendaftaran tidak valid.', '', array('response' => 400));
    }

    $values = array(
        'judul_pelatihan' => fresh_consultant_registration_post_value('judul_pelatihan'),
        'jumlah_peserta'  => fresh_consultant_registration_post_value('jumlah_peserta'),
        'nama_perusahaan' => fresh_consultant_registration_post_value('nama_perusahaan'),
        'nama_pemohon'    => fresh_consultant_registration_post_value('nama_pemohon'),
        'jabatan'         => fresh_consultant_registration_post_value('jabatan'),
        'email_pemohon'   => sanitize_email(fresh_consultant_registration_post_value('email_pemohon')),
        'telepon_pemohon' => fresh_consultant_registration_post_value('telepon_pemohon'),
        'pesan'           => isset($_POST['pesan']) && is_string($_POST['pesan'])
            ? sanitize_textarea_field(wp_unslash($_POST['pesan']))
            : '',
    );

    if (
        $values['nama_perusahaan'] === '' ||
        $values['nama_pemohon'] === '' ||
        $values['email_pemohon'] === '' ||
        $values['telepon_pemohon'] === ''
    ) {
        wp_die('Lengkapi semua data wajib sebelum mengirim pendaftaran.', '', array('response' => 400));
    }

    if (
        $source === 'beranda' &&
        ($values['judul_pelatihan'] === '' || $values['pesan'] === '')
    ) {
        wp_die('Judul pelatihan dan pesan wajib diisi.', '', array('response' => 400));
    }

    if (!is_email($values['email_pemohon'])) {
        wp_die('Alamat email tidak valid.', '', array('response' => 400));
    }

    if (!preg_match('/^[0-9]+$/', $values['telepon_pemohon'])) {
        wp_die('Nomor telepon hanya boleh berisi angka.', '', array('response' => 400));
    }

    if (
        $values['jumlah_peserta'] !== '' &&
        false === filter_var(
            $values['jumlah_peserta'],
            FILTER_VALIDATE_INT,
            array('options' => array('min_range' => 1))
        )
    ) {
        wp_die('Jumlah peserta harus berupa angka minimal 1.', '', array('response' => 400));
    }

    if (fresh_consultant_registration_post_value('persetujuan') !== '1') {
        wp_die('Konfirmasi data wajib disetujui sebelum pendaftaran dikirim.', '', array('response' => 400));
    }

    $registration_id = wp_insert_post(
        array(
            'post_type'   => 'fresh_reg',
            'post_status' => 'private',
            'post_title'  => sprintf(
                '%s - %s',
                $values['nama_perusahaan'],
                $values['judul_pelatihan'] !== '' ? $values['judul_pelatihan'] : 'Pendaftaran Pelatihan'
            ),
        ),
        true
    );

    if (is_wp_error($registration_id)) {
        error_log('Fresh Consultant: unable to save training registration: ' . $registration_id->get_error_message());
        wp_die('Pendaftaran belum dapat disimpan. Silakan coba kembali.', '', array('response' => 500));
    }

    $meta = array(
        '_fresh_reg_judul_pelatihan' => $values['judul_pelatihan'],
        '_fresh_reg_jumlah_peserta' => $values['jumlah_peserta'],
        '_fresh_reg_nama_perusahaan' => $values['nama_perusahaan'],
        '_fresh_reg_nama_pemohon'    => $values['nama_pemohon'],
        '_fresh_reg_jabatan'         => $values['jabatan'],
        '_fresh_reg_email_pemohon'   => $values['email_pemohon'],
        '_fresh_reg_telepon_pemohon' => $values['telepon_pemohon'],
        '_fresh_reg_pesan'           => $values['pesan'],
        '_fresh_reg_persetujuan'     => '1',
    );

    foreach ($meta as $meta_key => $value) {
        if (false === add_post_meta($registration_id, $meta_key, $value, true)) {
            error_log('Fresh Consultant: unable to save registration field "' . $meta_key . '".');
            wp_delete_post($registration_id, true);
            wp_die('Pendaftaran belum dapat disimpan. Silakan coba kembali.', '', array('response' => 500));
        }
    }

    wp_safe_redirect(
        add_query_arg(
            'registration',
            'success',
            fresh_consultant_page_url($source)
        )
    );
    exit;
}
add_action('admin_post_fresh_submit_training_registration', 'fresh_consultant_handle_registration_submission');
add_action('admin_post_nopriv_fresh_submit_training_registration', 'fresh_consultant_handle_registration_submission');