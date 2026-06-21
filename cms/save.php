<?php

require_once __DIR__ . '/partials/session.php';
cms_session_start();
require_once __DIR__ . '/database/db.php';

$action         = $_POST['action'] ?? $_GET['action'] ?? '';
$redirect_param = $_POST['redirect'] ?? 'home&tab=hero';

$public_actions = ['submit_survey'];





if (!in_array($action, $public_actions) && !cms_is_authenticated()) {
    header('Location: login.php');
    exit;
}




if (!in_array($action, $public_actions) && !($conn instanceof mysqli)) {
    die('CMS database is not connected. Check the DigitalOcean DB environment variables, SSL mode, and schema import.');
}





function esc($conn, $val)
{
    return mysqli_real_escape_string($conn, trim($val ?? ''));
}

function redirect($url)
{
    header("Location: $url");
    exit;
}

function redirectDash($view, $tab, $status = 'saved=1')
{
    $append = $status ? "&$status" : "";

    
    
    
    $authToken = function_exists('cms_auth_token') ? cms_auth_token() : '';
    $authQuery = $authToken !== '' ? '&auth=' . urlencode($authToken) : '';
    redirect("dashboard.php?view=$view&tab=$tab$append$authQuery");
}

function uploadImage($fileField, $prefix, $destDir = '../assets/img/uploads/')
{
    if (!isset($_FILES[$fileField]) || $_FILES[$fileField]['error'] !== UPLOAD_ERR_OK) return false;
    if (!is_dir($destDir) && !mkdir($destDir, 0755, true)) return false;
    if (!is_writable($destDir)) return false;

    $ext = strtolower(pathinfo($_FILES[$fileField]['name'], PATHINFO_EXTENSION));
    $mime = mime_content_type($_FILES[$fileField]['tmp_name']);
    if ($ext !== 'webp' || $mime !== 'image/webp') return false;

    $filename = $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (move_uploaded_file($_FILES[$fileField]['tmp_name'], $destDir . $filename)) {
        return preg_replace('#^\.\./#', '', $destDir) . $filename;
    }
    return false;
}

function deleteRecordWithImage($conn, $table, $id, $pathCol = 'image_path')
{
    $res = mysqli_query($conn, "SELECT $pathCol FROM $table WHERE id=$id");
    if ($row = mysqli_fetch_assoc($res)) {
        $file = '../' . $row[$pathCol];
        if (!empty($row[$pathCol]) && str_starts_with($row[$pathCol], 'assets/img/uploads/') && file_exists($file)) {
            unlink($file);
        }
        mysqli_query($conn, "DELETE FROM $table WHERE id=$id");
    }
}




$id    = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
$order = (int)($_POST['display_order'] ?? 0);




switch ($action) {

    case 'submit_survey':
        if (!($conn instanceof mysqli)) {
            redirect('../satisfaction.php?error=1');
        }

        $name    = esc($conn, $_POST['client_name']);
        $service = esc($conn, $_POST['service_type']);
        $rating  = (int)$_POST['rating'];
        $comment = esc($conn, $_POST['feedback']);
        $sql = "INSERT INTO satisfaction_survey (client_name, service_type, rating, feedback) VALUES ('$name', '$service', $rating, '$comment')";
        redirect('../satisfaction.php?' . (mysqli_query($conn, $sql) ? 'success=1' : 'error=1'));

    case 'update_site_content':
        if (isset($_POST['content']) && is_array($_POST['content'])) {
            foreach ($_POST['content'] as $key => $value) {
                $k = esc($conn, $key);
                $v = esc($conn, $value);
                mysqli_query($conn, "INSERT INTO site_content (content_key, content_value) VALUES ('$k', '$v') ON DUPLICATE KEY UPDATE content_value = '$v'");
            }
        }
        $image_fields = ['hero_image', 'about_hero_image', 'contact_hero_image', 'portfolio_hero_image', 'services_hero_image', 'blog_hero_image'];
        foreach ($image_fields as $field) {
            if ($path = uploadImage($field, $field, '../assets/img/')) {
                $f = esc($conn, $field);
                $p = esc($conn, $path);
                mysqli_query($conn, "INSERT INTO site_content (content_key, content_value) VALUES ('$f', '$p') ON DUPLICATE KEY UPDATE content_value = '$p'");
            }
        }
        
        
        $authToken = cms_auth_token();
        $authQuery = $authToken !== '' ? '&auth=' . urlencode($authToken) : '';
        redirect("dashboard.php?view=$redirect_param&saved=1$authQuery");

        
    case 'add_checklist':
    case 'update_checklist':
        $text = esc($conn, $_POST['item_text']);
        $cat  = esc($conn, $_POST['category']);
        if ($action === 'add_checklist' && $text) {
            mysqli_query($conn, "INSERT INTO audit_checklist (category, item_text, display_order) VALUES ('$cat', '$text', $order)");
        } elseif ($id > 0) {
            mysqli_query($conn, "UPDATE audit_checklist SET item_text='$text', category='$cat', display_order=$order WHERE id=$id");
        }
        redirectDash('home', 'checklist');

    case 'delete_checklist':
        if ($id > 0) mysqli_query($conn, "DELETE FROM audit_checklist WHERE id=$id");
        redirectDash('home', 'checklist', 'deleted=1');

        
    case 'add_gallery':
        $title = esc($conn, $_POST['title']);
        $sub   = esc($conn, $_POST['subtitle']);
        $cat   = esc($conn, $_POST['category'] ?? 'audit');
        if ($path = uploadImage('image', 'gal')) {
            $p = esc($conn, $path);
            mysqli_query($conn, "INSERT INTO gallery (image_path, title, subtitle, category, display_order) VALUES ('$p', '$title', '$sub', '$cat', $order)");
        }
        redirectDash('home', 'gallery');

    case 'update_gallery_meta':
        $title = esc($conn, $_POST['title']);
        $sub   = esc($conn, $_POST['subtitle']);
        $cat   = esc($conn, $_POST['category'] ?? 'audit');
        if ($id > 0) {
            mysqli_query($conn, "UPDATE gallery SET title='$title', subtitle='$sub', category='$cat', display_order=$order WHERE id=$id");
            if ($path = uploadImage('image', 'gal')) {
                $p = esc($conn, $path);
                mysqli_query($conn, "UPDATE gallery SET image_path='$p' WHERE id=$id");
            }
        }
        redirectDash('home', 'gallery');

    case 'delete_gallery':
        if ($id > 0) deleteRecordWithImage($conn, 'gallery', $id);
        redirectDash('home', 'gallery', 'deleted=1');

        
    case 'add_faq':
    case 'update_faq':
        $q = esc($conn, $_POST['question']);
        $a = esc($conn, $_POST['answer']);
        if ($action === 'add_faq' && $q && $a) {
            mysqli_query($conn, "INSERT INTO faqs (question, answer, display_order) VALUES ('$q', '$a', $order)");
        } elseif ($id > 0) {
            mysqli_query($conn, "UPDATE faqs SET question='$q', answer='$a', display_order=$order WHERE id=$id");
        }
        redirectDash('home', 'faqs');

    case 'delete_faq':
        if ($id > 0) mysqli_query($conn, "DELETE FROM faqs WHERE id=$id");
        redirectDash('home', 'faqs', 'deleted=1');

        
    case 'add_service_card':
    case 'update_service_card':
        $icon = esc($conn, $_POST['icon_class']);
        $title = esc($conn, $_POST['title']);
        $desc = esc($conn, $_POST['description']);
        if ($action === 'add_service_card' && $title && $desc) {
            mysqli_query($conn, "INSERT INTO service_cards (icon_class, title, description, display_order) VALUES ('$icon', '$title', '$desc', $order)");
        } elseif ($id > 0) {
            mysqli_query($conn, "UPDATE service_cards SET icon_class='$icon', title='$title', description='$desc', display_order=$order WHERE id=$id");
        }
        redirectDash('services', 'cards');

    case 'delete_service_card':
        if ($id > 0) mysqli_query($conn, "DELETE FROM service_cards WHERE id=$id");
        redirectDash('services', 'cards', 'deleted=1');

        
    case 'add_timeline':
    case 'edit_timeline':
        $year  = esc($conn, $_POST['year']);
        $title = esc($conn, $_POST['title']);
        $desc  = esc($conn, $_POST['description']);
        if ($action === 'add_timeline') {
            mysqli_query($conn, "INSERT INTO about_timeline (year, title, description, display_order) VALUES ('$year', '$title', '$desc', $order)");
        } elseif ($id > 0) {
            mysqli_query($conn, "UPDATE about_timeline SET year='$year', title='$title', description='$desc', display_order=$order WHERE id=$id");
        }
        redirectDash('about', 'hero');

    case 'delete_timeline':
        if ($id > 0) mysqli_query($conn, "DELETE FROM about_timeline WHERE id=$id");
        redirectDash('about', 'hero', 'deleted=1');

        
    case 'add_team':
        $name = esc($conn, $_POST['name']);
        $role = esc($conn, $_POST['role']);
        $desc = esc($conn, $_POST['description']);
        if ($path = uploadImage('image', 'team')) {
            $p = esc($conn, $path);
            mysqli_query($conn, "INSERT INTO team_members (name, role, description, image_path, display_order) VALUES ('$name', '$role', '$desc', '$p', $order)");
        }
        redirectDash('about', 'team');

    case 'update_team_meta':
        $name = esc($conn, $_POST['name']);
        $role = esc($conn, $_POST['role']);
        $desc = esc($conn, $_POST['description']);
        if ($id > 0) {
            mysqli_query($conn, "UPDATE team_members SET name='$name', role='$role', description='$desc', display_order=$order WHERE id=$id");
            if ($path = uploadImage('image', 'team')) {
                $p = esc($conn, $path);
                mysqli_query($conn, "UPDATE team_members SET image_path='$p' WHERE id=$id");
            }
        }
        redirectDash('about', 'team');

    case 'delete_team':
        if ($id > 0) deleteRecordWithImage($conn, 'team_members', $id);
        redirectDash('about', 'team', 'deleted=1');

        
    case 'add_commitment':
    case 'update_commitment':
        $title = esc($conn, $_POST['title']);
        $desc  = esc($conn, $_POST['description']);
        if ($action === 'add_commitment' && $title && $desc) {
            mysqli_query($conn, "INSERT INTO about_commitments (title, description, display_order) VALUES ('$title', '$desc', $order)");
        } elseif ($id > 0) {
            mysqli_query($conn, "UPDATE about_commitments SET title='$title', description='$desc', display_order=$order WHERE id=$id");
        }
        redirectDash('about', 'commitments');

    case 'delete_commitment':
        if ($id > 0) mysqli_query($conn, "DELETE FROM about_commitments WHERE id=$id");
        redirectDash('about', 'commitments', 'deleted=1');

        
    case 'add_logo':
        $alt = esc($conn, $_POST['alt_text']);
        if ($path = uploadImage('image', 'logo')) {
            $p = esc($conn, $path);
            mysqli_query($conn, "INSERT INTO about_logos (image_path, alt_text, display_order) VALUES ('$p', '$alt', $order)");
        }
        redirectDash('about', 'logos');

    case 'update_logo':
    case 'update_logo_alt':
        $alt = esc($conn, $_POST['alt_text']);
        if ($id > 0) {
            mysqli_query($conn, "UPDATE about_logos SET alt_text='$alt', display_order=$order WHERE id=$id");
            if ($path = uploadImage('image', 'logo')) {
                $p = esc($conn, $path);
                mysqli_query($conn, "UPDATE about_logos SET image_path='$p' WHERE id=$id");
            }
        }
        redirectDash('about', 'logos');

    case 'delete_logo':
        if ($id > 0) deleteRecordWithImage($conn, 'about_logos', $id);
        redirectDash('about', 'logos', 'deleted=1');

        
    case 'add_project':
    case 'update_project':
        $company = esc($conn, $_POST['company']);
        $tag     = esc($conn, $_POST['tag']);
        $summary = esc($conn, $_POST['summary']);
        $results = esc($conn, $_POST['results']);

        if ($action === 'add_project') {
            $p = ($path = uploadImage('image', 'proj')) ? esc($conn, $path) : '';
            mysqli_query($conn, "INSERT INTO portfolio_projects (company, tag, summary, results, image_path, display_order) VALUES ('$company', '$tag', '$summary', '$results', '$p', $order)");
        } elseif ($id > 0) {
            mysqli_query($conn, "UPDATE portfolio_projects SET company='$company', tag='$tag', summary='$summary', results='$results', display_order=$order WHERE id=$id");
            if ($path = uploadImage('image', 'proj')) {
                $p = esc($conn, $path);
                mysqli_query($conn, "UPDATE portfolio_projects SET image_path='$p' WHERE id=$id");
            }
        }
        redirectDash('portfolio', 'projects');

    case 'delete_project':
        if ($id > 0) deleteRecordWithImage($conn, 'portfolio_projects', $id);
        redirectDash('portfolio', 'projects', 'deleted=1');

        
    case 'add_testimonial':
    case 'update_testimonial':
        $quote = esc($conn, $_POST['quote']);
        $name  = esc($conn, $_POST['author_name']);
        $role  = esc($conn, $_POST['author_role']);
        $video = esc($conn, $_POST['video_url']);
        if ($action === 'add_testimonial' && $quote && $name) {
            mysqli_query($conn, "INSERT INTO testimonials (quote, author_name, author_role, video_url, display_order) VALUES ('$quote', '$name', '$role', '$video', $order)");
        } elseif ($id > 0) {
            mysqli_query($conn, "UPDATE testimonials SET quote='$quote', author_name='$name', author_role='$role', video_url='$video', display_order=$order WHERE id=$id");
        }
        redirectDash('portfolio', 'testimonials');

    case 'delete_testimonial':
        if ($id > 0) mysqli_query($conn, "DELETE FROM testimonials WHERE id=$id");
        redirectDash('portfolio', 'testimonials', 'deleted=1');

        
    case 'add_client_logo':
        $alt = esc($conn, $_POST['alt_text']);
        if ($path = uploadImage('image', 'client')) {
            $p = esc($conn, $path);
            mysqli_query($conn, "INSERT INTO portfolio_client_logos (image_path, alt_text, display_order) VALUES ('$p', '$alt', $order)");
        }
        redirectDash('portfolio', 'clients');

    case 'update_client_logo':
        $alt = esc($conn, $_POST['alt_text']);
        if ($id > 0) {
            mysqli_query($conn, "UPDATE portfolio_client_logos SET alt_text='$alt', display_order=$order WHERE id=$id");
            if ($path = uploadImage('image', 'client')) {
                $p = esc($conn, $path);
                mysqli_query($conn, "UPDATE portfolio_client_logos SET image_path='$p' WHERE id=$id");
            }
        }
        redirectDash('portfolio', 'clients');

    case 'delete_client_logo':
        if ($id > 0) deleteRecordWithImage($conn, 'portfolio_client_logos', $id);
        redirectDash('portfolio', 'clients', 'deleted=1');

        
    case 'mark_read':
        if ($id > 0) mysqli_query($conn, "UPDATE contact_submissions SET is_read = 1 WHERE id = $id");
        redirectDash('contact', 'inbox', '');

    case 'mark_unread':
        if ($id > 0) mysqli_query($conn, "UPDATE contact_submissions SET is_read = 0 WHERE id = $id");
        redirectDash('contact', 'inbox', '');

    case 'delete_contact_submission':
        if ($id > 0) mysqli_query($conn, "DELETE FROM contact_submissions WHERE id = $id");
        redirectDash('contact', 'inbox', 'deleted=1');

        
    case 'delete_survey':
        if ($id > 0) mysqli_query($conn, "DELETE FROM satisfaction_survey WHERE id = $id");
        redirectDash('feedback', 'surveys', 'deleted=1');

        
    case 'add_blog_post':
    case 'update_blog_post':
        $title = esc($conn, $_POST['title']);
        $slug = esc($conn, $_POST['slug']);
        $excerpt = esc($conn, $_POST['excerpt']);
        $body = esc($conn, $_POST['body']);
        $published = isset($_POST['is_published']) ? 1 : 0;

        if ($slug === '') {
            $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $title), '-'));
        }

        if ($action === 'add_blog_post' && $title && $slug) {
            mysqli_query($conn, "INSERT INTO blog_posts (title, slug, excerpt, body, is_published, display_order) VALUES ('$title', '$slug', '$excerpt', '$body', $published, $order)");
        } elseif ($id > 0) {
            mysqli_query($conn, "UPDATE blog_posts SET title='$title', slug='$slug', excerpt='$excerpt', body='$body', is_published=$published, display_order=$order WHERE id=$id");
        }
        redirectDash('blog', 'posts');

    case 'delete_blog_post':
        if ($id > 0) mysqli_query($conn, "DELETE FROM blog_posts WHERE id = $id");
        redirectDash('blog', 'posts', 'deleted=1');

    default:
        break;
}

mysqli_close($conn);
redirect('dashboard.php');
