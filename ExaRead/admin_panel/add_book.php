
<?php
// ExaRead/admin_panel/add_book.php

require_once '../includes/db.php';
requireAdmin();

$message = '';
$error   = '';

/*
|--------------------------------------------------------------------------
| Upload Directories
|--------------------------------------------------------------------------
| add_book.php is inside:
| ExaRead/admin_panel/
|
| ../uploads/     -> ExaRead/uploads/
| ../uploads/pdf/ -> ExaRead/uploads/pdf/
|--------------------------------------------------------------------------
*/

$uploadDir = __DIR__ . '/../uploads/';
$pdfDir    = __DIR__ . '/../uploads/pdf/';

// Create folders automatically if they don't exist
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (!is_dir($pdfDir)) {
    mkdir($pdfDir, 0777, true);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title       = sanitize($_POST['title'] ?? '');
    $author      = sanitize($_POST['author'] ?? '');
    $category    = sanitize($_POST['category'] ?? '');
    $description = sanitize($_POST['description'] ?? '');

    $cover_image = null;
    $pdf_file    = null;


    /*
    |--------------------------------------------------------------------------
    | Cover Image Upload
    |--------------------------------------------------------------------------
    */

    if (
        isset($_FILES['cover_image']) &&
        $_FILES['cover_image']['error'] === UPLOAD_ERR_OK
    ) {

        $imgExt = strtolower(
            pathinfo(
                $_FILES['cover_image']['name'],
                PATHINFO_EXTENSION
            )
        );

        $allowedImgExts = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($imgExt, $allowedImgExts, true)) {

            $newImgName = time() . '_' . uniqid() . '.' . $imgExt;

            if (
                move_uploaded_file(
                    $_FILES['cover_image']['tmp_name'],
                    $uploadDir . $newImgName
                )
            ) {

                $cover_image = $newImgName;

            } else {

                $error = 'Failed to move uploaded image file.';
            }

        } else {

            $error = 'Invalid image format. Allowed: JPG, JPEG, PNG, WEBP.';
        }
    }


    /*
    |--------------------------------------------------------------------------
    | PDF Upload
    |--------------------------------------------------------------------------
    */

    if (
        empty($error) &&
        isset($_FILES['pdf_file']) &&
        $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK
    ) {

        $pdfExt = strtolower(
            pathinfo(
                $_FILES['pdf_file']['name'],
                PATHINFO_EXTENSION
            )
        );

        if ($pdfExt === 'pdf') {

            $newPdfName = time() . '_pdf_' . uniqid() . '.pdf';

            if (
                move_uploaded_file(
                    $_FILES['pdf_file']['tmp_name'],
                    $pdfDir . $newPdfName
                )
            ) {

                $pdf_file = $newPdfName;

            } else {

                $error = 'Failed to move uploaded PDF file.';
            }

        } else {

            $error = 'Invalid PDF file. Please upload a .pdf document.';
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Insert Book into Database
    |--------------------------------------------------------------------------
    */

    if (
        empty($error) &&
        $title !== '' &&
        $author !== ''
    ) {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO books
            (title, author, category, description, cover_image, pdf_file)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ssssss",
                $title,
                $author,
                $category,
                $description,
                $cover_image,
                $pdf_file
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = 'Book added successfully!';

            } else {

                $error = 'Database error: ' . mysqli_stmt_error($stmt);
            }

            mysqli_stmt_close($stmt);

        } else {

            $error = 'Failed to prepare database query.';
        }

    } elseif (empty($error)) {

        $error = 'Title and Author are required fields.';
    }
}


$pageTitle   = 'Add Book - ExaRead Admin';
$activeAdmin = 'add_book';

require_once 'includes/admin_header.php';

?>


<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="ad-card p-4">

            <h4 class="fw-bold mb-4">
                <i class="fa-solid fa-plus me-2"></i>
                Add New Book
            </h4>


            <?php if ($message): ?>

                <div class="alert alert-success">
                    <?= sanitize($message) ?>
                </div>

            <?php endif; ?>


            <?php if ($error): ?>

                <div class="alert alert-danger">
                    <?= sanitize($error) ?>
                </div>

            <?php endif; ?>


            <form
                method="POST"
                enctype="multipart/form-data"
                class="row g-3"
            >

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Book Title
                    </label>

                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        required
                        placeholder="Enter book title"
                    >

                </div>


                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Author
                    </label>

                    <input
                        type="text"
                        name="author"
                        class="form-control"
                        required
                        placeholder="Enter author name"
                    >

                </div>


                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Category
                    </label>

                    <input
                        type="text"
                        name="category"
                        class="form-control"
                        placeholder="e.g. Programming, Web Dev"
                    >

                </div>


                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Cover Photo (Optional)
                    </label>

                    <input
                        type="file"
                        name="cover_image"
                        class="form-control"
                        accept="image/*"
                    >

                </div>


                <div class="col-12">

                    <label class="form-label fw-semibold">
                        Book PDF File (Optional)
                    </label>

                    <input
                        type="file"
                        name="pdf_file"
                        class="form-control"
                        accept=".pdf"
                    >

                </div>


                <div class="col-12">

                    <label class="form-label fw-semibold">
                        Description
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="3"
                        placeholder="Short overview of the book..."
                    ></textarea>

                </div>


                <div class="col-12 text-end mt-4">

                    <button
                        type="submit"
                        class="btn btn-ad-primary px-4"
                    >

                        <i class="fa-solid fa-cloud-arrow-up me-2"></i>
                        Upload Book

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<?php require_once 'includes/admin_footer.php'; ?>
