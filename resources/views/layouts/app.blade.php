<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<title>Dashboard</title>
    
    @include('layouts.css')
</head>

<body>
	<div class="wrapper">
		@include('layouts.sidebar')

		<div class="main">
			@include('layouts.topbar')

			<main class="content">
				@yield('content')
			</main>

			@include('layouts.footer')
		</div>
	</div>

	@include('layouts.js')

</body>

</html>