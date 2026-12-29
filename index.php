<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Registration</title>
<link href="https://fonts.googleapis.com/css2?family=Newsreader&family=Special+Elite&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css"></head><body>
<main>
<h1>Registration form</h1>
<?php
$f = ['name'=>'Full name','email'=>'Email','phone'=>'Phone (10 digits)','course'=>'Course','about'=>'Why do you want to join?'];
$v = []; $errors = [];
foreach ($f as $k=>$label) $v[$k] = is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : '';
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$sent = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($sent) {
    foreach ($v as $k=>$x) if ($x === '') $errors[] = "Fill in: {$f[$k]}";
    if ($v['email'] && !filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
    if ($v['phone'] && !preg_match('/^\d{10}$/', $v['phone'])) $errors[] = 'Phone must be 10 digits.';
}
if ($sent && !$errors): ?>
<span class="stamp">Received</span>
<p>Your application was submitted successfully.</p>
<table>
<?php foreach ($f as $k=>$label): ?><tr><th><?= e($label) ?></th><td><?= nl2br(e($v[$k])) ?></td></tr>
<?php endforeach; ?></table>
<p><a href="index.php">Fill in another form</a></p>
<?php else: ?>
<?php foreach ($errors as $m): ?><p class="err"><?= e($m) ?></p><?php endforeach; ?>
<p class="err" id="msg" hidden></p>
<form method="post" id="reg" novalidate>
<?php foreach ($f as $k=>$label): ?>
<label for="<?= $k ?>"><?= e($label) ?></label>
<?php if ($k === 'course'): ?><select id="course" name="course"><option value="">Choose a course</option>
<?php foreach (['Web Development','Data Science','Cloud Computing'] as $c): ?><option <?= $v[$k]===$c?'selected':'' ?>><?= $c ?></option><?php endforeach; ?></select>
<?php elseif ($k === 'about'): ?><textarea id="about" name="about" rows="3"><?= e($v[$k]) ?></textarea>
<?php else: ?><input id="<?= $k ?>" name="<?= $k ?>" value="<?= e($v[$k]) ?>">
<?php endif; endforeach; ?>
<button>Submit application</button>
</form>
<?php endif; ?>
</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$('#reg').on('submit', function (ev) {
  let problem = '';
  if ($(this).find('input,select,textarea').toArray().some(el => !el.value.trim())) problem = 'Fill in every field.';
  else if (!/^\S+@\S+\.\S+$/.test($('#email').val().trim())) problem = 'Enter a valid email.';
  else if (!/^\d{10}$/.test($('#phone').val().trim())) problem = 'Phone must be 10 digits.';
  if (problem) { ev.preventDefault(); $('#msg').text(problem).prop('hidden', false); }
});
</script>
</body></html>
