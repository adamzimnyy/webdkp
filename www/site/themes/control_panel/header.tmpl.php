<?php
if(security::hasAccess("controlPanel")) {
	$url = dispatcher::getUrl();
	$toSelect = "home";
	if(fileutil::ContainsPath($url,"admin/security")) $toSelect = "security";
	else if(fileutil::ContainsPath($url,"admin/themes")) $toSelect = "themes";
	else if(fileutil::ContainsPath($url,"admin/databasefunctions")) $toSelect = "databasefunctions";

	$showSecurity = (security::hasAccess("Edit Users") || security::hasAccess("Edit Permissions") || security::hasAccess("Edit User Groups"));
	$showThemes = (security::hasAccess("Manage Themes"));
?>
<header id="header">
	<div class="header-brand">
		<?php if(is_file(__DIR__.'/images/header/title.gif')) { ?>
			<img id="headerTitle" src="<?=$theme->getAbsDirectory()?>images/header/title.gif" alt="WebDKP" />
		<?php } else { ?>
			<span id="headerTitle" class="header-title-text">WebDKP Control Center</span>
		<?php } ?>
	</div>
	<nav aria-label="Main">
		<ul id="controlTabs">
			<li class="<?=($toSelect=="home"?"selected":"back")?>"><a href="<?=$SiteRoot?>admin/">Control Center</a></li>
			<?php if($showThemes){ ?><li class="<?=($toSelect=="themes"?"selected":"back")?>"><a href="<?=$SiteRoot?>admin/themes">Themes</a></li><?php } ?>
			<?php if($showSecurity){ ?><li class="<?=($toSelect=="security"?"selected":"back")?>"><a href="<?=$SiteRoot?>admin/security">User Administration</a></li><?php } ?>
			<?php if($showSecurity){ ?><li class="<?=($toSelect=="databasefunctions"?"selected":"back")?>"><a href="<?=$SiteRoot?>admin/databasefunctions">Database Functions</a></li><?php } ?>
		</ul>
	</nav>
</header>
<?php } else { ?>
<header id="header">
	<div class="header-brand">
		<?php if(is_file(__DIR__.'/images/header/title.gif')) { ?>
			<img id="headerTitle" src="<?=$theme->getAbsDirectory()?>images/header/title.gif" alt="WebDKP" />
		<?php } else { ?>
			<span id="headerTitle" class="header-title-text">WebDKP Admin</span>
		<?php } ?>
	</div>
	<nav aria-label="Main">
		<ul id="controlTabs">
			<li class="selected"><a href="<?=$SiteRoot?>admin/login">Login</a></li>
			<li class="back"><a href="<?=$SiteRoot?>">Return to Site</a></li>
		</ul>
	</nav>
</header>
<?php } ?>
