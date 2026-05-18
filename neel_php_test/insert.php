<?php
if($_SERVER['REQUEST_METHOD']==='POST'){
    $booktitle=$_POST['booktitle'];
    $authorname=$_POST['authorname'];
    $genre=$_POST['genre'];
    $totalcopies=$_POST['totalcopies'];
    $availablecopies=$_POST['availablecopiies'];
    
    
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <div class="mb-3">
                <label for="" class="form-label">Book Title</label>
                <input
                    type="text"
                    class="form-control"
                    name="Title"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
                <div class="mb-3">
                    <label for="" class="form-label">Author Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="Author Name"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                    <div class="mb-3">
                        <label for="" class="form-label">Genre</label>
                        <input
                            type="text"
                            class="form-control"
                            name="Genre"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                        <div class="mb-3">
                            <label for="" class="form-label">Total Copies</label>
                            <input
                                type="text"
                                class="form-control"
                                name=""
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                            <div class="mb-3">
                                <label for="" class="form-label">Available Copies</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    name="AvailableCopies"
                                    id=""
                                    aria-describedby="helpId"
                                    placeholder=""
                                />
                                <small id="helpId" class="form-text text-body-secondary"
                                    >Help text</small
                                >
                            </div>
                            
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
