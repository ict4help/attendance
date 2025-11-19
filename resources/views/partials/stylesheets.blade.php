<link rel="shortcut icon" href="{{ asset('public') }}/favicon.ico" type="image/x-icon">

<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous"> -->

<!-- This is the previous script -->
<link rel="stylesheet" href="{{ url('public/quickadmin/bootstrap-5.2.3-dist/css') }}/bootstrap.min.css"/>
<!-- https://icons.getbootstrap.com/ -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"/>
<!-- <link rel="stylesheet" href="{{ url('quickadmin/css') }}/bootstrap-icons.css"/> -->
<!-- https://github.com/lipis/flag-icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css">
<!-- <link rel="stylesheet" href="{{ url('quickadmin/css') }}/flag-icons.min.css"/> -->
<!-- <link rel="stylesheet" href="{{ url('public/quickadmin/css') }}/bootstrap-datepicker-1.8.0.css"/> -->
<!-- <link rel="stylesheet" href="{{ url('public/quickadmin/fullcalendar') }}/fullcalendar.css"/> -->
<!-- untill here _____________________________________ -->

<!-- This is the new script -->
<link rel="stylesheet" href="{{ url('public/quickadmin/css') }}/bootstrap-datepicker-1.8.0.css"/>
<link rel="stylesheet" href="{{ url('public/quickadmin/css/reports') }}/2.9.2-semantic.min.css"/>
<link rel="stylesheet" href="{{ url('public/quickadmin/css/reports') }}/2.0.8-css-dataTables.semanticui.css"/>
<link rel="stylesheet" href="{{ url('public/quickadmin/css/reports') }}/3.0.2-css-buttons.semanticui.css"/>
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.bootstrap5.css"/>

<style>
	shadow_text {
		color: white;
		text-shadow: 2px 2px 4px #000000;
		font-family: "Monotype Corsiva";
		font-size: 2em; /* 40px/16=2.5em */
	}
	a, u {
		/*Remove the underline for anchors-links*/
		text-decoration: none;
		color: #a8a7a7;
	}

	a:hover {
		color: grey;
		/*font-size: 18px;*/
	}

	#calendar {
		width: 100%;
	    height: 100%;
        /*max-width: 900px;*/
        /*min-height: 600px;*/
        margin: 0 auto;
        background: #f8f9fa;
        padding: 10px;
        border-radius: 10px;
    }

    @media (max-width: 991.98px) {
        .sidebar { display: none !important; }
        .main-wrapper { margin-left: 0 !important; }
    }
    
</style>