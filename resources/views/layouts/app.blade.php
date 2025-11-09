<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- <meta charset="utf-8" /> -->
        <!-- <meta http-equiv="X-UA-Compatible" content="IE=edge" /> -->
        <!-- <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" /> -->
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Blog Admin</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <script>

          function deleted(){
            return confirm("You want to Delete this..");
          }
        </script>

       <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <!-- <style>
    body {
      /* margin: 20px; */
      background-color: #f2f6fc;
      color: #69707a;
      font-family: Arial, sans-serif;
    }
    .container {
      max-width: 1200px;
      margin: auto;
    }
    .card {
      background: #fff;
      border-radius: 0.35rem;
      box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.15);
      margin-bottom: 20px;
    }
    .card-header {
      font-weight: 500;
      padding: 1rem;
      background-color: rgba(33, 40, 50, 0.03);
      border-bottom: 1px solid rgba(33, 40, 50, 0.125);
    }
    .card-body {
      padding: 1.25rem;
    }
    .img-profile {
      height: 10rem;
      border-radius: 50%;
    }
    .form-control {
      width: 100%;
      padding: 0.75rem;
      margin-top: 0.25rem;
      margin-bottom: 1rem;
      border: 1px solid #c5ccd6;
      border-radius: 0.35rem;
      font-size: 0.9rem;
    }
    textarea.form-control {
      resize: vertical;
      min-height: 100px;
    }
    .btn {
      padding: 0.6rem 1.2rem;
      border: none;
      border-radius: 0.35rem;
      cursor: pointer;
      font-size: 0.9rem;
    }
    .btn-primary {
      background-color: #0061f2;
      color: #fff;
    }
    .nav {
      display: flex;
      gap: 1rem;
      margin-bottom: 1rem;
      border-bottom: 1px solid #ddd;
      padding-bottom: 0.5rem;
    }
    .nav a {
      text-decoration: none;
      color: #69707a;
      padding-bottom: 0.25rem;
      border-bottom: 2px solid transparent;
    }
    .nav a.active {
      color: #0061f2;
      border-bottom-color: #0061f2;
    }
    .row {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }
    .col {
      flex: 1;
      min-width: 280px;
    }
  </style> -->

  <!-- Load CKEditor 5 -->
      <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<!-- contactpage css link -->
   <!-- Bootstrap 5 CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <!-- Icons -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css" integrity="sha512-pVCM5+SN2+qwj36KonHToF2p1oIvoU3bsqxphdOIWMYmgr4ZqD3t5DjKvvetKhXGc/ZG5REYTT6ltKfExEei/Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/MaterialDesign-Webfont/5.3.45/css/materialdesignicons.css" integrity="sha256-NAxhqDvtY0l4xn+YVa6WjAcmd94NNfttjNsDmNatFVc=" crossorigin="anonymous" />

   <style>
    body {
      margin: 0;
      background-color: #f8f9fa;
    }
    .project-list-table {
      border-collapse: separate;
      border-spacing: 0 12px;
    }
    .project-list-table tr {
      background-color: #fff;
    }
    .avatar-sm {
      height: 2rem;
      width: 2rem;
    }
    .avatar-title {
      align-items: center;
      background-color: #3b76e1;
      color: #fff;
      display: flex;
      font-weight: 500;
      height: 100%;
      justify-content: center;
      width: 100%;
    }
  </style>
  
<!--end contactpage css link -->

<!-- <script>
  function deletemsg(){
    return comfirm('You want to delete it!...');
  }
</script> -->

<!-- detailpage css -->
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
  <style>
    body,h1,h2,h3,h4,h5 {font-family: "Raleway", sans-serif}
   .blog-container {
    max-width: 800px;       /* limit width */
    margin: 40px auto;      /* center horizontally & add vertical spacing */
    padding: 20px;
  }
    .blog-card img {
    width: 100%;
    height: 300px;
    object-fit: cover;      /* crop nicely */
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
  }
  </style>
<!-- end detailpage css -->

<!-- switch btn css -->
 <style>
 /* Toggle Switch Style */
 .switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 24px;
 }
 .switch input {
  opacity: 0;
  width: 0;
  height: 0;
 }
 .slider {
  position: absolute;
  cursor: pointer;
  top: 0; left: 0;
  right: 0; bottom: 0;
  background-color: #ccc;
  transition: .4s;
  border-radius: 24px;
 }
 .slider:before {
  position: absolute;
  content: "";
  height: 18px;
  width: 18px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: .4s;
  border-radius: 50%;
 }
 input:checked + .slider {
  background-color: #28a745; /* green when active */
 }
 input:checked + .slider:before {
  transform: translateX(26px);
 }
 </style>
<!-- switch btn css -->

<!-- for toasted alert  -->
 <!-- Bootstrap CSS -->
 <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> -->

 <!-- Bootstrap JS (required for Toasts) -->
 <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->
<!-- end for toasted alert -->


    </head>
    <body class="font-sans antialiased">

        @include('frontend.navbar')

        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
              @include('frontend.sidebar')    
            </div>
            @yield('contant')
        </div>    
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
        <!-- <script>
         CKEDITOR.replace('content');
        </script> -->

          <script>
    ClassicEditor
      .create(document.querySelector('#editor'))
      .then(editor => {
        const form = document.querySelector('form');
        form.addEventListener('submit', () => {
          document.querySelector('#editor').value = editor.getData();
        });
      })
      .catch(error => {
        console.error('CKEditor error:', error);
      });
  </script>

<!-- contactpage js link -->

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  // Enable tooltips
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el){
    new bootstrap.Tooltip(el);
  });
  </script>
<!--end contactpage js link -->  

<!-- toased js -->
  
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <script src="dist/use-bootstrap-toaster.min.js"></script>

 <script>
  function closeBtnToast(){
    toast({
      body: 'This is a toast message with a close button only.',
      autohide: false, // keeps it visible until manually closed
      closeBtn: true,  // adds the close button
      placement: 'top-right', // optional: top-right corner
    });
  }
 </script>
<!-- endtoased js -->

    </body>
</html>