<?php
require __DIR__ . '/includes/admin_header.php';
require __DIR__ . '/../config/database.php';
$action=$_GET['action']??'';$id=(int)($_GET['id']??0);$error='';$edit=null;
$uploadDir=__DIR__.'/../assets/uploads/garages/';
$uploadWeb='../assets/uploads/garages/';
if(!is_dir($uploadDir)) mkdir($uploadDir,0775,true);
if($action==='delete'&&$id){$st=$pdo->prepare("DELETE FROM shops WHERE id=?");$st->execute([$id]);header('Location: shops.php?deleted=1');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['shop_name']??'');$image=trim($_POST['existing_image']??'');$email=trim($_POST['email']??'');$phone=trim($_POST['phone']??'');$address=trim($_POST['address']??'');$pin=trim($_POST['pincode']??'');$desc=trim($_POST['description']??'');$hours=trim($_POST['working_hours']??'');$editId=(int)($_POST['id']??0);$password=$_POST['password']??'';
 if(isset($_FILES['image']) && $_FILES['image']['error']!==UPLOAD_ERR_NO_FILE){
  if($_FILES['image']['error']!==UPLOAD_ERR_OK) $error='Garage image upload failed.';
  elseif($_FILES['image']['size']>5*1024*1024) $error='Garage image must be 5 MB or smaller.';
  else{
   $mime=(new finfo(FILEINFO_MIME_TYPE))->file($_FILES['image']['tmp_name']);
   $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
   if(!isset($allowed[$mime])) $error='Garage image must be JPG, PNG or WEBP.';
   else{
    $filename='garage_'.bin2hex(random_bytes(8)).'.'.$allowed[$mime];
    if(move_uploaded_file($_FILES['image']['tmp_name'],$uploadDir.$filename)) $image='assets/uploads/garages/'.$filename;
    else $error='Unable to save the garage image.';
   }
  }
 }
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||$phone===''||$address===''||$pin==='')$error='Please complete all required shop details.';
 elseif(!$editId && strlen($password)<8)$error='A new shop account requires a password of at least 8 characters.';
 else{
  try{
   $pdo->beginTransaction();
   if($editId){
    $st=$pdo->prepare("SELECT owner_user_id FROM shops WHERE id=?");$st->execute([$editId]);$owner=$st->fetch();
    $st=$pdo->prepare("UPDATE users SET full_name=?,email=?,phone=?,address=? WHERE id=?");$st->execute([$name,$email,$phone,$address,$owner['owner_user_id']]);
    $st=$pdo->prepare("UPDATE shops SET shop_name=?,image=?,email=?,phone=?,address=?,pincode=?,description=?,working_hours=? WHERE id=?");$st->execute([$name,$image,$email,$phone,$address,$pin,$desc,$hours,$editId]);
   }else{
    $hash=password_hash($password,PASSWORD_DEFAULT);
    $st=$pdo->prepare("INSERT INTO users(full_name,email,phone,address,password_hash,role) VALUES(?,?,?,?,?,'shop')");$st->execute([$name,$email,$phone,$address,$hash]);$uid=$pdo->lastInsertId();
    $st=$pdo->prepare("INSERT INTO shops(owner_user_id,shop_name,image,email,phone,address,pincode,description,working_hours) VALUES(?,?,?,?,?,?,?,?,?)");$st->execute([$uid,$name,$image,$email,$phone,$address,$pin,$desc,$hours]);
   }
   $pdo->commit();header('Location: shops.php?saved=1');exit;
  }catch(PDOException $e){if($pdo->inTransaction())$pdo->rollBack();$error=$e->getCode()==23000?'This email is already in use.':'Unable to save the garage.';}
 }
}
if($action==='edit'&&$id){$st=$pdo->prepare("SELECT * FROM shops WHERE id=?");$st->execute([$id]);$edit=$st->fetch();}
$rows=$pdo->query("SELECT s.*,u.status AS account_status FROM shops s JOIN users u ON u.id=s.owner_user_id ORDER BY s.id DESC")->fetchAll();
?>
<div class="page-heading"><div><div class="eyebrow">Partners</div><h1>Garages</h1><p>Register and manage service centers.</p></div><a href="shops.php?action=add" class="btn btn-red"><i class="bi bi-plus-lg me-2"></i>Add Garage</a></div>
<?php if(isset($_GET['saved'])): ?><div class="alert alert-success alert-admin">Garage saved successfully.</div><?php endif; ?><?php if(isset($_GET['deleted'])): ?><div class="alert alert-success alert-admin">Garage deleted successfully.</div><?php endif; ?><?php if($error): ?><div class="alert alert-danger alert-admin"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if($action==='add'||$edit): ?><div class="admin-panel form-panel mb-4"><div class="panel-head"><div><h5><?= $edit?'Edit Garage':'Register Garage' ?></h5><span><?= $edit?'Update garage details':'Create a shop login account and garage profile' ?></span></div></div>
<form method="post" enctype="multipart/form-data" class="p-4"><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>"><input type="hidden" name="existing_image" value="<?= htmlspecialchars($edit['image']??'') ?>"><div class="row g-3">
<div class="col-md-6"><label class="form-label">Garage Name *</label><input class="form-control admin-input" name="shop_name" value="<?= htmlspecialchars($edit['shop_name']??'') ?>" required></div>
<div class="col-md-6"><label class="form-label">Garage Image</label><input class="form-control admin-input" type="file" name="image" accept=".jpg,.jpeg,.png,.webp"><div class="form-text text-secondary">JPG, PNG or WEBP · maximum 5 MB</div><?php if(!empty($edit['image'])): ?><div class="mt-2"><img src="../<?= htmlspecialchars($edit['image']) ?>" alt="Garage" style="width:90px;height:65px;object-fit:cover;border-radius:8px;"></div><?php endif; ?></div>
<div class="col-md-6"><label class="form-label">Email *</label><input class="form-control admin-input" type="email" name="email" value="<?= htmlspecialchars($edit['email']??'') ?>" required></div>
<div class="col-md-6"><label class="form-label">Phone *</label><input class="form-control admin-input" name="phone" value="<?= htmlspecialchars($edit['phone']??'') ?>" required></div>
<div class="col-md-6"><label class="form-label">Pincode *</label><input class="form-control admin-input" name="pincode" value="<?= htmlspecialchars($edit['pincode']??'') ?>" required></div>
<div class="col-12"><label class="form-label">Address *</label><input class="form-control admin-input" name="address" value="<?= htmlspecialchars($edit['address']??'') ?>" required></div>
<div class="col-md-6"><label class="form-label">Working Hours</label><input class="form-control admin-input" name="working_hours" value="<?= htmlspecialchars($edit['working_hours']??'24/7') ?>"></div>
<?php if(!$edit): ?><div class="col-md-6"><label class="form-label">Shop Login Password *</label><input class="form-control admin-input" type="password" name="password" minlength="8" required></div><?php endif; ?>
<div class="col-12"><label class="form-label">Description</label><textarea class="form-control admin-textarea" name="description" rows="3"><?= htmlspecialchars($edit['description']??'') ?></textarea></div>
</div><div class="mt-4 d-flex gap-2"><button class="btn btn-red">Save Garage</button><a href="shops.php" class="btn btn-soft">Cancel</a></div></form></div><?php endif; ?>
<div class="admin-panel"><div class="panel-head"><div><h5>Registered garages</h5><span><?= count($rows) ?> records</span></div></div><div class="table-wrap"><table class="admin-table"><thead><tr><th>#</th><th>Garage</th><th>Contact</th><th>Location</th><th>Account</th><th>Actions</th></tr></thead><tbody>
<?php if(!$rows): ?><tr><td colspan="6"><div class="empty-state"><i class="bi bi-shop"></i>No garages registered yet.</div></td></tr><?php else: foreach($rows as $r): ?><tr><td><?= $r['id'] ?></td><td><?php if(!empty($r['image'])): ?><img src="../<?= htmlspecialchars($r['image']) ?>" alt="Garage" style="width:58px;height:42px;object-fit:cover;border-radius:7px;margin-right:8px;vertical-align:middle;"><?php endif; ?><strong><?= htmlspecialchars($r['shop_name']) ?></strong><br><span class="muted"><?= htmlspecialchars($r['email']) ?></span></td><td><?= htmlspecialchars($r['phone']) ?></td><td><?= htmlspecialchars($r['address']) ?><br><span class="muted"><?= htmlspecialchars($r['pincode']) ?></span></td><td><span class="badge-status"><?= htmlspecialchars($r['account_status']) ?></span></td><td><div class="action-group"><a class="action-btn" href="shops.php?action=edit&id=<?= $r['id'] ?>"><i class="bi bi-pencil"></i></a><a data-confirm="Delete this garage and its shop account?" class="action-btn danger" href="shops.php?action=delete&id=<?= $r['id'] ?>"><i class="bi bi-trash3"></i></a></div></td></tr><?php endforeach; endif; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/includes/admin_footer.php'; ?>
