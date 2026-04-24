<?php


if (!isset($_SESSION["id"])) {
    header("Location:../../index.php");
    exit;
}
$id = $_POST["id"]??$_GET["id"];
$data = get_one_blog($id, $conn)
    ?>

<style>
    body {
        background: linear-gradient(135deg, #667eea, #764ba2);
    }

    .form-box {
        background: rgba(255, 255, 255, 0.95);
        padding: 30px;
        border-radius: 15px;
        margin-top: 80px;
    }
</style>

</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="form-box">

                    <h3 class="text-center mb-4">Edit Blog</h3>

                    <form action="index.php?page=Controlblogs&action=edit" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $id; ?>">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" placeholder="Title" name="title"
                                value="<?= $data["title"] ?? $_SESSION["Plog"]["title"] ?>">
                            <label>Title</label>
                        </div>


                        <div class="form-floating mb-3">
                            <textarea class="form-control" placeholder="Content" style="height:120px"
                                name="content"><?= $data["content"] ?? $_SESSION["Plog"]["content"] ?></textarea>
                            <label>Content</label>
                        </div>


                        <div class="mb-3">
                            <input type="file" class="form-control" name="image">
                        </div>

                        <button class="btn btn-success w-100">Edit</button>

                    </form>

                    <div class="text-center mt-3">
                        <a href="index.php?page=blogs">Back to Blogs</a>
                    </div>

                </div>

            </div>
        </div>
    </div>