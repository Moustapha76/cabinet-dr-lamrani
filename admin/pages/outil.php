<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digitasen - Dashboard</title>
    <link rel="shortcut icon" href="../../public/assets/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="../public/css/admin.css">
    <link rel="stylesheet" href="../../public/lightbox.min.css">
</head>
<body>
   <div class="preloader">
        <div class="loader">
            <div class="circle"></div>
            <div class="circle"></div>
            <div class="circle"></div>
            <div class="circle"></div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="menu-burger">
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
        </div>
    <?php include 'aside.php'; ?>
    <main>
        <?php
        $alert = "";

        if(isset($_GET['p']) && $_GET['p'] == 'banner' && isset($_GET['action']) && $_GET['action'] == 'ras'){$alert="Les informations ont été mises à jour.";}
        if(isset($_GET['p']) && $_GET['p'] == 'addCategory' && isset($_GET['action']) && $_GET['action'] == 'ras'){$alert="Les informations ont été mises à jour.";}
        if(isset($_GET['p']) && $_GET['p'] == 'accueil' && isset($_GET['action']) && $_GET['action'] == 'ras'){$alert="Les informations ont été mises à jour.";}
        if(isset($_GET['p']) && $_GET['p'] == 'presentation' && isset($_GET['action']) && $_GET['action'] == 'ras'){$alert="Les informations ont été mises à jour.";} 
        if(isset($_GET['p']) && $_GET['p'] == 'setting' && isset($_GET['action']) && $_GET['action'] == 'ras'){$alert="Les informations ont été mises à jour.";}
        if(isset($_GET['p']) && $_GET['p'] == 'lead' && isset($_GET['action']) && $_GET['action'] == 'success'){$alert="Lead supprimé avec succès.";}
        if(isset($_GET['p']) && $_GET['p'] == 'banner' && isset($_GET['action']) && $_GET['action'] == 'success'){$alert="Bandeau ajouté avec succès.";}
        if(isset($_GET['p']) && $_GET['p'] == 'addService' && isset($_GET['action']) && $_GET['action'] == 'success'){$alert="Service ajouté avec succès";}
        if(isset($_GET['p']) && $_GET['p'] == 'services' && isset($_GET['action']) && $_GET['action'] == 'delsuccess'){$alert="Service supprimé avec succès.";}
        if(isset($_GET['p']) && $_GET['p'] == 'actu' && isset($_GET['action']) && $_GET['action'] == 'delsuccess'){$alert="L'article a été supprimé avec succès.";}
        if(isset($_GET['p']) && $_GET['p'] == 'produits' && isset($_GET['action']) && $_GET['action'] == 'delsuccess'){$alert="L'article a été supprimé avec succès.";}
        if(isset($_GET['p']) && $_GET['p'] == 'commande' && isset($_GET['action']) && $_GET['action'] == 'delsuccess'){$alert="La commande a été supprimé avec succès.";}
        if(isset($_GET['p']) && $_GET['p'] == 'galery' && isset($_GET['action']) && $_GET['action'] == 'delsuccess'){$alert="Image(s) supprimée(s) avec succès.";}
        if(isset($_GET['p']) && $_GET['p'] == 'galery' && isset($_GET['action']) && $_GET['action'] == 'ras'){$alert="Image ajoutée avec succès.";}
        if(isset($_GET['p']) && $_GET['p'] == 'actu' && isset($_GET['action']) && $_GET['action'] == 'ras'){$alert="L'article a été mis à jour avec succès.";}
        if(isset($_GET['p']) && $_GET['p'] == 'produits' && isset($_GET['action']) && $_GET['action'] == 'ras'){$alert="L'article a été mis à jour avec succès.";}
        if(isset($_GET['p']) && $_GET['p'] == 'updateProduit' && isset($_GET['action']) && $_GET['action'] == 'ras'){$alert="L'article a été mis à jour avec succès.";}
        if(isset($_GET['p']) && $_GET['p'] == 'actu' && $_GET['action'] == 'success'){$alert="L'article a été ajouté avec succès.";}
        if(isset($_GET['p']) && $_GET['p'] == 'produits' && isset($_GET['action']) && $_GET['action'] == 'success'){$alert="L'article a été ajouté avec succès.";}
        if(isset($_GET['p']) && $_GET['p'] == 'updateProduit' && isset($_GET['action']) && $_GET['action'] == 'success'){$alert="L'article a été ajouté avec succès.";}
        if(isset($_GET['p']) && isset($_GET['action']) && isset($_GET['action']) && $_GET['action'] == 'extension'){$alert="L'extension du fichier n'est pas pris en charge.";}
        if(isset($_GET['p']) && isset($_GET['action']) && isset($_GET['action']) && $_GET['action'] == 'taille'){$alert="L'image est trop lourde.";}
        if(isset($_GET['p']) && $_GET['p'] == 'actu' && isset($_GET['action']) && $_GET['action'] == 'success' && $_GET['opt'] == 'sujet'){$alert="Le sujet a été ajouté avec succès.";}
        if(isset($_GET['p']) && $_GET['p'] == 'actu' && isset($_GET['action']) && $_GET['action'] == 'delsuccess' && $_GET['opt'] == 'sujet'){$alert="Le sujet a été supprimé avec succès.";}

        if(!empty($alert)){ ?>
        <div class="alerte"><?= $alert ?> <a class="fermer"><i class="fa-solid fa-xmark"></i></a></div><?php
        }
        include 'main.php'; 
        ?>
    </main>
    </div>
    <script src="../../public/lightbox-plus-jquery.min.js"></script>
    <script>
        let fermer = document.querySelector('.fermer');
        fermer.addEventListener('click',()=>{
            document.querySelector('.alerte').classList.add('hidden');
        })
    </script>
    <!-- Place the first <script> tag in your HTML's <head> -->
    <script src="https://cdn.tiny.cloud/1/5ld0qnfhpkpso3i5ls4n3czm1jk2fhiv80gm4o6feeuh14ku/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
    <!-- Place the following <script> and <textarea> tags your HTML's <body> -->
    <script>
       tinymce.init({
        selector: 'textarea#premiumskinsandicons-fluent',
        language: 'fr_FR',  // Spécifiez la langue française
        plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount linkchecker',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat | code ',
    });
    </script>





    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <script src="../public/js/admin.js"></script>

    <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>

    <script>

       jQuery(document).ready(function($){

        $('#leads, #articles, #services, #categories, #orders, #clients').DataTable({

            pageLength: 100,
            language: {

            lengthMenu: "Afficher  _MENU_ par page",

            info: "Page _PAGE_ sur _PAGES_",

            search: "Recherche  ",

            paginate: {

                first:      "Premier",

                last:       "Dernier",

                next:       "Suivant",

                previous:   "Précédent"

            }

            }

        });



    });

    </script>



</body>

</html>