<?php
if (!isset($_SESSION["id"])) {
    header("Location:../../index.php");
    exit;
}
?>
<style>
    body {
        background: linear-gradient(135deg, #667eea, #764ba2);
    }

    .card img {
        height: 200px;
        object-fit: cover;
    }
</style>

</head>

<body>
    <div class="container mt-5">

        <h2 class="text-center text-white mb-4">My Blogs</h2>

        <div class="row">

            <?php
            $data = get_data_blogs($conn, $_SESSION["id"]) ?? "";
            $num = 0;
            if (empty($data)):
                echo "Start by creating your first blog post ";
            else:
                foreach ($data as $key => $value):
                    $num++;
                    ?>
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <img src="public/assets/img/<?= $value['image']; ?>" class="card-img-top">

                            <div class="card-body">
                                <h6>ID:<?= $num ?></h6>
                                <h6>CREATE_AT:<?= $value["create_at"] ?></h6>
                                <h5 class="card-title"><?= $value["title"] ?></h5>
                                <p class="card-text">
                                    <?= $value["content"] ?>
                                </p>
                                <form action="index.php?page=update_blog" method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?= $value['id']; ?>">
                                    <button type="submit" class="btn btn-primary btn-sm">Edit</button>
                                </form>

                                <form action="index.php?page=Controlblogs&action=delete" method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?= $value['id']; ?>">

                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this blog?')">
                                        Delete
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                <?php endforeach;
            endif ?>
        </div>

        <!-- Add Blog Button -->
        <div class="text-center mt-4">
            <a href="index.php?page=create_blog" class="btn btn-success">+ Add Blog</a>
        </div>

    </div>