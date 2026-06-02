<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand"
href="/dashboard">

Admin Panel

</a>

<button
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbar">

<span class="navbar-toggler-icon"></span>

</button>

<div
class="collapse navbar-collapse"
id="navbar">

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<a
href="/dashboard"
class="nav-link">

Dashboard

</a>

</li>

<li class="nav-item">

<a
href="/profile"
class="nav-link">

Profile

</a>

</li>

<li class="nav-item">

<a
href="/skills"
class="nav-link">

Skills

</a>

</li>

<li class="nav-item">

<a
href="/projects"
class="nav-link">

Projects

</a>

</li>

<li class="nav-item">

<form
method="POST"
action="/logout">

@csrf

<button
class="btn btn-danger btn-sm">

Logout

</button>

</form>

</li>

</ul>

</div>

</div>

</nav>