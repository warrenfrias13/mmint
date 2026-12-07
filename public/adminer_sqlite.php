<?php
/** Adminer - Compact database management
* @link https://www.adminer.org/
* @author Jakub Vrana, https://www.vrana.cz/
* @copyright 2007 Jakub Vrana
* @license https://www.apache.org/licenses/LICENSE-2.0 Apache License, Version 2.0
* @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License, version 2 (one or other)
* @version 6.3.2
*/namespace
Adminer;if(isset($_GET["status"]))$_GET["variables"]=$_GET["status"];if(isset($_GET["import"]))$_GET["sql"]=$_GET["import"];const
VERSION="6.3.2";error_reporting(24575);set_error_handler(function($ed,$hd){return!!preg_match('~^Undefined (array key|offset|index)~',$hd);},E_WARNING|E_NOTICE);if(!preg_match('~^(unsafe_raw)?$~',ini_get("filter.default"))||ini_get("filter.default_flags")){foreach(['_GET','_POST','_COOKIE','_SERVER']as$X){$Fl=filter_input_array(constant("INPUT$X"),FILTER_UNSAFE_RAW);if($Fl)$$X=$Fl;}}$_COOKIE=array_filter($_COOKIE,'is_scalar');if(function_exists("mb_internal_encoding"))mb_internal_encoding("8bit");function
connection($f=null){return($f?:Db::$instance);}function
adminer(){return
Adminer::$instance;}function
driver(){return
Driver::$instance;}function
connect(){$Qb=adminer()->credentials();$K=Driver::connect($Qb[0],$Qb[1],$Qb[2]);return(is_object($K)?$K:null);}function
idf_unescape($t){if(!preg_match('~^[`\'"[]~',$t))return$t;$Cf=substr($t,-1);return
str_replace($Cf.$Cf,$Cf,substr($t,1,-1));}function
q($R){return
connection()->quote($R);}function
idx($Aa,$w,$i=null){return($Aa&&array_key_exists($w,$Aa)?$Aa[$w]:$i);}function
number($X){return
preg_replace('~[^0-9]+~','',$X);}function
int_type(){return'(tiny|small|medium|big)?int(eger|\d)?';}function
number_type(){return'(^('.int_type().'|decimal|numeric|number|real|(binary_|half_|scaled_)?float\d?|(binary_)?double( precision)?|(small)?money)$)';}function
text_type(){return'char|text'.(JUSH=="sql"?'|enum|set':'');}function
geometry_type(){return'^(geom|(multi)?(point|linestring|polygon))[a-z]*$';}function
is_user_type($V){return
in_array($V,idx(driver()->structuredTypes(),lang(0),[]));}function
full_type_sql(array$k){$V=$k["type"];return(is_user_type($V)?idf_escape($V).substr($k["full_type"],strlen($V)):$k["full_type"]);}function
is_searchable(array$k,array$X){if(!isset($k["privileges"]["where"]))return
false;if(preg_match('~NULL$~',$X["op"]))return
true;$V=$k["type"];$tj=$X["val"];$Sa='binary$|bytea|raw|image|bfile|^vector$'.(JUSH=="mssql"?'|^timestamp$':'|^bit').(JUSH=="oracle"?'|^blob|^long|rowid':'');if(preg_match("~$Sa~",$V))return
false;if(JUSH=="pgsql"&&!preg_match('~'.text_type().'~',$V)){$Zg="CAST(NULL AS $V)";if(driver()->convertSearch($Zg,$X,$k)==$Zg){if($X["op"]=="SQL")return
false;static$vj=[];$I="SELECT ".adminer()->selectSearchCondition($Zg,$X["op"]?:"IN",$tj);if(!isset($vj[$I]))$vj[$I]=!!connection()->query($I);return$vj[$I];}}if(preg_match(number_type(),$V)){$C='-?\d+(\.\d+)?';$Eg='';if(preg_match('~IN$~',$X["op"])){$tj=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$tj);$Eg="( *, *$C)*";}elseif($X["op"]=="BETWEEN")$Eg="\\s+AND\\s+$C";return
preg_match('~^'.$C.$Eg.'$~i',$tj);}if(preg_match('~^(small)?date|^timestamp~',$V))return
preg_match('~^\d+-\d+-\d+~',$tj);if(preg_match('~^time~',$V))return
preg_match('~^\d+:\d+~',$tj);if(preg_match('~^bool~',$V)||(JUSH=="mssql"&&$V=="bit"))return
preg_match('~^(t|f|true|false|[01])$~i',$tj);return
true;}function
bracket_escape($t,$La=false){static$ml=[':'=>':1',']'=>':2','['=>':3','"'=>':4','='=>':5'];return
strtr($t,($La?array_flip($ml):$ml));}function
url_escape($R){static$ml=[];if(!$ml){$ml=[' '=>'+'];foreach(str_split("\"'<>#%&+=?".ini_get("arg_separator.input"))as$eb)$ml[$eb]=sprintf('%%%02X',ord($eb));for($r=0;$r<256;$r++){if($r<32||$r>126)$ml[chr($r)]=sprintf('%%%02X',$r);}}return
strtr((string)$R,$ml);}function
min_version($em,$Wf="",$f=null){$f=connection($f);$Kj=$f->server_info;if($Wf&&preg_match('~([\d.]+)-MariaDB~',$Kj,$A)){$Kj=$A[1];$em=$Wf;}return$em&&version_compare($Kj,$em)>=0;}function
charset(Db$Db){return(min_version("5.5.3",0,$Db)?"utf8mb4":"utf8");}function
ini_set($sh,$Y){return(function_exists('ini_set')?\ini_set($sh,$Y):false);}function
ini_bool($Xe){$X=ini_get($Xe);return(preg_match('~^(on|true|yes)$~i',$X)||(int)$X);}function
ini_bytes($Xe){$X=ini_get($Xe);switch(strtolower(substr($X,-1))){case'g':$X=(int)$X*1024;case'm':$X=(int)$X*1024;case'k':$X=(int)$X*1024;}return$X;}function
max_input_vars($L,$Hh){$Zf=(int)ini_get("max_input_vars");return($Zf?(int)floor(($Zf-$Hh)/$L):0);}function
max_input_vars_error(){$Xe="max_input_vars";return
lang(1,"<b>$Xe = ".ini_get($Xe)."</b>");}function
sid(){static$K;if($K===null)$K=(SID&&!($_COOKIE&&ini_bool("session.use_cookies")));return$K;}function
set_password($dm,$O,$Vl,$F){if(is_string($F)&&!$_COOKIE["adminer_key"]){$Qh=session_get_cookie_params();$_COOKIE["adminer_key"]=rand_string();cookie("adminer_key",$_COOKIE["adminer_key"],$Qh["lifetime"]);}$_SESSION["pwds"][$dm][$O][$Vl]=(is_string($F)?[encrypt_string($F,$_COOKIE["adminer_key"])]:$F);}function
get_password(){$K=get_session("pwds");if(is_array($K))$K=($_COOKIE["adminer_key"]?decrypt_string($K[0],$_COOKIE["adminer_key"]):false);return$K;}function
get_val($I,$k=0,$Cb=null){$Cb=connection($Cb);$J=$Cb->query($I);if(!is_object($J))return
false;$L=$J->fetch_row();return($L?$L[$k]:false);}function
get_vals($I,$d=0){$K=[];$J=connection()->query($I);if(is_object($J)){while($L=$J->fetch_row())$K[]=$L[$d];}return$K;}function
get_key_vals($I,$f=null,$Oj=true){$f=connection($f);$K=[];$J=$f->query($I);if(is_object($J)){while($L=$J->fetch_row()){if($Oj)$K[$L[0]]=$L[1];else$K[]=$L[0];}}return$K;}function
get_rows($I,$f=null,$j="<p class='error'>"){$Cb=connection($f);$K=[];$J=$Cb->query($I);if(is_object($J)){while($L=$J->fetch_assoc())$K[]=$L;}elseif(!$J&&!$f&&$j&&(defined('Adminer\PAGE_HEADER')||$j=="-- "))echo$j.adminer()->error()."\n";return$K;}function
unique_array($L,array$v){foreach($v
as$u){if(preg_match("~^(PRIMARY|UNIQUE)$~",$u["type"])&&!$u["partial"]&&!$u["invalid"]){$K=[];foreach($u["columns"]as$w){if(!isset($L[$w]))continue
2;$K[$w]=$L[$w];}return$K;}}}function
where_function($ae,$d,array$k){if($ae=="md5")return
driver()->md5($d,$k)?:$d;return(in_array($ae,driver()->functions)||in_array($ae,driver()->grouping)?apply_sql_function($ae,$d):$d);}function
where(array$Z,array$l=[]){$K=[];foreach((array)$Z["where"]as$w=>$X){$w=bracket_escape($w,true);$d=idf_escape($w);$k=idx($l,$w,[]);$Bd=$k["type"];$jf=$k&&(is_blob($k)||preg_match('~binary~',$Bd));$K[]=$d.($jf&&!is_utf8($X)?" = ".driver()->quoteBinary($X):(JUSH=="sql"&&$Bd=="json"?" = CAST(".q($X)." AS JSON)":(JUSH=="pgsql"&&preg_match('~^jsonb?$~',$k["full_type"])?"::jsonb = ".q($X)."::jsonb":(JUSH=="pgsql"&&preg_match('~\.~',$Bd)?"::text = ".q($X):(JUSH=="sql"&&is_numeric($X)&&preg_match('~\.~',$X)?" LIKE ".q($X):(JUSH=="mssql"&&strpos($Bd,"datetime")===false?" LIKE ".q(preg_replace('~[_%[]~','[\0]',$X)):" = ".unconvert_field($k,q($X))))))));if(JUSH=="sql"&&preg_match('~char|text~',$Bd)&&preg_match("~[^ -@]~",$X))$K[]="$d = ".q($X)." COLLATE ".charset(connection())."_bin";}foreach((array)$Z["null"]as$w)$K[]=idf_escape($w)." IS NULL";foreach((array)$Z["col"]as$r=>$c){$X=idx($Z["val"],$r);$K[]=where_function(idx($Z["fun"],$r),idf_escape($c),idx($l,$c,[])).($X!==null?" = ".q($X):" IS NULL");}return
implode(" AND ",$K);}function
where_columns(array$l){$K=[];foreach((array)$_GET["null"]as$w)$K[$w]=true;foreach(array_keys((array)$_GET["where"])as$w)$K[bracket_escape($w,true)]=true;foreach((array)$_GET["col"]as$c)$K[$c]=true;return
array_intersect_key($K,$l);}function
where_check($X,array$l=[]){parse_str($X,$hb);return
where($hb,$l);}function
where_link($r,$d,$Y,$ph="="){$mh=($Y!==null?$ph:"IS NULL");return"&where[$r][col]=".url_escape($d).($mh!=first(adminer()->operators())?"&where[$r][op]=".url_escape($mh):"")."&where[$r][val]=".url_escape($Y);}function
convert_fields(array$e,array$l,array$N=[]){$K="";foreach($e
as$w=>$X){if($N&&!in_array(idf_escape($w),$N))continue;$Ba=convert_field($l[$w]);if($Ba)$K
.=", $Ba AS ".idf_escape($w);}return$K;}function
cookie_path(){return
strtr(preg_replace('~\?.*~','',$_SERVER["REQUEST_URI"]),[";"=>"%3B",","=>"%2C"]);}function
cookie($B,$Y,$Mf=2592000){header("Set-Cookie: $B=".rawurlencode($Y).($Mf?"; expires=".gmdate("D, d M Y H:i:s",time()+$Mf)." GMT":"")."; path=".cookie_path().(HTTPS?"; secure":"").($B=="adminer_import"?"":"; HttpOnly")."; SameSite=lax",false);}function
php_error_text($j){return(ini_bool("html_errors")?html_entity_decode(strip_tags($j)):$j);}function
php_errors($Za){$gd=[];set_error_handler(function($ed,$j)use(&$gd){$gd[]=preg_replace('~^\w+\([^)]*\)( \[[^]]*])?:\s*~','',php_error_text($j));return
true;},E_WARNING|E_NOTICE);$Za();restore_error_handler();return$gd;}function
get_url($Ol,$Ib){$gd=php_errors(function()use($Ol,$Ib,&$K,&$ue){$http_response_header=null;$K=file_get_contents($Ol,false,$Ib);$ue=(function_exists('http_get_last_response_headers')?http_get_last_response_headers():$http_response_header);});return[$K,(preg_match('~^HTTP/[\d.]+ (\d+)~',idx($ue,0,''),$A)?$A[1]:''),(array)$ue,($K===false?implode("\n",$gd):''),];}function
json_decode_exact($qf){$qf=str_replace(['\\\\','\\"'],['\\u005c','\\u0022'],$qf);$qf=preg_replace('~"(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','"\\\\u0001$1',$qf);return
json_decode(preg_replace('~"[^"]*+"(*SKIP)(*FAIL)|-?\d[-+.\deE]*+~','"\\\\u0001$0"',$qf));}function
json_scalar($X){return(is_string($X)&&substr($X,0,1)=="\1"?substr($X,1):$X);}function
json_encode_exact($X,$Kd=0){$qf=str_replace(['\\\\','\\"'],["\2","\3"],json_encode($X,$Kd));$qf=preg_replace('~"\\\\u0001(-?\d[^"\\\\]*)"|(")\\\\u0001(\\\\u0001[^"]*+")|"[^"]*+"(*SKIP)(*FAIL)~','$1$2$3',$qf);return
str_replace(["\2","\3"],['\\\\','\\"'],$qf);}function
get_settings($Lb){parse_str($_COOKIE[$Lb],$Pj);return$Pj;}function
get_setting($w,$Lb="adminer_settings",$i=null){return
idx(get_settings($Lb),$w,$i);}function
save_settings(array$Pj,$Lb="adminer_settings"){$Y=http_build_query($Pj+get_settings($Lb));cookie($Lb,$Y);$_COOKIE[$Lb]=$Y;}function
restart_session(){if(!ini_bool("session.use_cookies")&&session_status()==PHP_SESSION_NONE)session_start();}function
stop_session($Nd=false){$Rl=ini_bool("session.use_cookies");if(!$Rl||$Nd){session_write_close();if($Rl&&ini_set("session.use_cookies",'0')===false)session_start();}}function&get_session($w){return$_SESSION[$w][DRIVER][SERVER][$_GET["username"]];}function
set_session($w,$X){$_SESSION[$w][DRIVER][SERVER][$_GET["username"]]=$X;}function
auth_url($dm,$O,$Vl,$h=null){$Nl=remove_from_uri(implode("|",array_keys(SqlDriver::$drivers))."|username|ext|".($h!==null?"db|":"").($dm=='mssql'||$dm=='pgsql'?"":"ns|").session_name());preg_match('~([^?]*)\??(.*)~',$Nl,$A);return"$A[1]?".(sid()?SID."&":"").($_GET["ext"]?"ext=".url_escape($_GET["ext"])."&":"").($dm!="server"||$O!=""?url_escape($dm)."=".url_escape($O)."&":"")."username=".url_escape($Vl).($h!=""?"&db=".url_escape($h):"").($A[2]?"&$A[2]":"");}function
is_ajax(){return($_SERVER["HTTP_X_REQUESTED_WITH"]=="XMLHttpRequest");}function
redirect($_,$pg=null,$Q=303){if($pg!==null){restart_session();$_SESSION["messages"][preg_replace('~^[^?]*~','',($_!==null?$_:$_SERVER["REQUEST_URI"]))][]=$pg;}if($_!==null){if($_=="")$_=".";header("Location: $_",true,$Q);exit;}}function
query_redirect($I,$_,$pg,$Qi=true,$md=true,$wd=false,$Yk=""){if($md){$jk=microtime(true);$wd=!connection()->query($I);$Yk=format_time($jk);}$bk=($I?adminer()->messageQuery($I,$Yk,$wd):"");if($wd){adminer()->error
.=adminer()->error().$bk.script("messagesPrint();")."<br>";return
false;}if($Qi)redirect($_,$pg.$bk);return
true;}class
Queries{static$queries=[];static$start=0;}function
remember_query($I){if(!Queries::$start)Queries::$start=microtime(true);Queries::$queries[]=(driver()->delimiter!=';'?$I:(preg_match('~;$~',$I)?"DELIMITER ;;\n$I;\nDELIMITER ":$I).";");}function
queries($I){remember_query($I);return
connection()->query($I);}function
apply_queries($I,array$U,$id='Adminer\table'){foreach($U
as$S){if(!queries("$I ".$id($S)))return
false;}return
true;}function
queries_redirect($_,$pg,$Qi){$Hi=implode("\n",Queries::$queries);$Yk=format_time(Queries::$start);return
query_redirect($Hi,$_,$pg,$Qi,false,!$Qi,$Yk);}function
format_time($jk){return
lang(2,max(0,microtime(true)-$jk));}function
relative_uri($Nl=''){return
preg_replace_callback('~^[^?]*~',function($A){return
str_replace(":","%3A",$A[0]);},preg_replace('~^[^?]*/([^?]*)~','\1',($Nl?:$_SERVER["REQUEST_URI"])));}function
remove_from_uri($Oh=""){return
substr(preg_replace("~(?<=[?&])($Oh".(SID?"":"|".session_name()).")=[^&]*&~",'',relative_uri()."&"),0,-1);}function
get_files($B,$fc=false){$Dd=$_FILES[$B];if(!$Dd)return
null;foreach($Dd
as$w=>$X)$Dd[$w]=(array)$X;$K=[];foreach($Dd["error"]as$w=>$j){if($j)return$j;$m=$Dd["name"][$w];$gl=$Dd["tmp_name"][$w];$Gb=file_get_contents($fc&&preg_match('~\.gz$~',$m)?"compress.zlib://$gl":$gl);if($fc){$jk=substr($Gb,0,3);if(function_exists("iconv")&&preg_match("~^\xFE\xFF|^\xFF\xFE~",$jk))$Gb=iconv("utf-16","utf-8",$Gb);elseif($jk=="\xEF\xBB\xBF")$Gb=substr($Gb,3);}$K[]=[$m,$Gb];}return$K;}function
get_file($w,$fc=false,$lc=""){$Gd=get_files($w,$fc);if(!is_array($Gd))return$Gd;$K='';foreach($Gd
as$Dd){$Gb=$Dd[1];$K
.=$Gb;if($lc)$K
.=(preg_match("($lc\\s*\$)",$Gb)?"":$lc)."\n\n";}return$K;}function
upload_error($j){$hg=($j==UPLOAD_ERR_INI_SIZE?ini_get("upload_max_filesize"):0);return($j?lang(3).($hg?" ".lang(4,$hg):""):lang(5));}function
is_utf8($X){return(preg_match('~~u',$X)&&!preg_match('~[\0-\x8\xB\xC\xE-\x1F]~',$X));}function
utf8_length($X){return
strlen(preg_replace('~[\x80-\xBF]~','',$X));}function
format_number($X){preg_match('~^#+([^#0]+)(?:(#+)\1)?(#*0)$~u',lang(6),$A);$Tj=strlen($A[3]);$K=number_format($X,0,".","");$K=preg_replace('~\B(?=(\d{'.(strlen($A[2])?:$Tj).'})*\d{'.$Tj.'}$)~',$A[1],$K);return
strtr($K,preg_split('~~u',lang(7),-1,PREG_SPLIT_NO_EMPTY));}function
format_status(array$T,$w){$X=idx($T,$w,'?');if(!is_numeric($X))return
h($X);if($X<0)return'?';$xa=($w=="Rows"&&(JUSH=="sqlite"||$T["Engine"]==(JUSH=="pgsql"?"table":"InnoDB")));$X=in_array($w,["Data_length","Index_length","Data_free"])?adminer()->formatSizeValue($X):format_number($X);return($xa?"~ ":"").$X;}function
friendly_url($X){return
preg_replace('~\W~i','-',$X);}function
table_status1($S,$xd=false){$K=table_status($S,$xd);return($K?reset($K):["Name"=>$S]);}function
column_foreign_keys($S){$K=[];foreach(adminer()->foreignKeys($S)as$n){foreach($n["source"]as$X)$K[$X][]=$n;}return$K;}function
fields_from_edit(){$K=[];foreach((array)$_POST["field_keys"]as$w=>$X){if($X!=""){$X=bracket_escape($X);$_POST["function"][$X]=$_POST["field_funs"][$w];$_POST["fields"][$X]=$_POST["field_vals"][$w];}}foreach((array)$_POST["fields"]as$w=>$X){$B=bracket_escape($w,true);$K[$B]=["field"=>$B,"full_type"=>"","type"=>"","privileges"=>["insert"=>1,"update"=>1,"where"=>1,"order"=>1],"null"=>true,"auto_increment"=>($B==driver()->primary),];}return$K;}function
dump_headers($He,$Hg=false){$K=adminer()->dumpHeaders($He,$Hg);$Jh=$_POST["output"];if($Jh!="text"||$K=="tar"){$Ab=($Jh!="text"&&$Jh!="file"&&preg_match('~^[0-9a-z]+$~',$Jh)?".$Jh":"");header("Content-Disposition: attachment; filename=".adminer()->dumpFilename($He).".$K$Ab");}session_write_close();if(!ob_get_level())ob_start(null,4096);ob_flush();flush();return$K;}function
dump_csv(array$L){$wl=$_POST["format"]=="tsv";foreach($L
as$w=>$X){if(preg_match('~["\n]|^0[^.]|\.\d*0$|'.($wl?'\t':'[,;]|^$').'~',$X))$L[$w]='"'.str_replace('"','""',$X).'"';}echo
implode(($_POST["format"]=="csv"?",":($wl?"\t":";")),$L)."\r\n";}function
parse_csv($Tb,$Ej){$K=[];preg_match_all('~(?>"[^"]*"|[^"\r\n]+)+~',$Tb,$Xf);foreach($Xf[0]as$L){preg_match_all("~((?>\"[^\"]*\")+|[^$Ej]*)$Ej~",$L.$Ej,$Yf);$K[]=$Yf[1];}return$K;}function
csv_value($X){return(preg_match('~^".*"$~s',$X)?idf_unescape($X):$X);}function
apply_sql_function($p,$d){return($p?($p=="unixepoch"?"DATETIME($d, '$p')":($p=="count distinct"?"COUNT(DISTINCT ":strtoupper("$p("))."$d)"):$d);}function
get_temp_dir(){return
ini_get("upload_tmp_dir")?:sys_get_temp_dir();}function
file_open_lock($m){if(is_link($m))return;$o=@fopen($m,"c+");if(!$o)return;@chmod($m,0660);if(!flock($o,LOCK_EX)){fclose($o);return;}return$o;}function
file_write_unlock($o,$Xb){rewind($o);fwrite($o,$Xb);ftruncate($o,strlen($Xb));file_unlock($o);}function
file_unlock($o){flock($o,LOCK_UN);fclose($o);}function
first(array$Aa){return
reset($Aa);}function
password_file($Ob){$m=get_temp_dir()."/adminer.key";if(!$Ob&&!file_exists($m))return'';$o=file_open_lock($m);if(!$o)return'';$K=stream_get_contents($o);if(!$K){$K=rand_string();file_write_unlock($o,$K);}else
file_unlock($o);return$K;}function
rand_string(){return(function_exists('random_bytes')?bin2hex(random_bytes(16)):md5(uniqid(strval(mt_rand()),true)));}function
select_value($X,$z,array$k,$Wk,array$hi=[]){if(is_array($X)){$K="";if(array_filter($X,'is_array')==array_values($X)){$wf=[];foreach($X
as$W)$wf+=array_fill_keys(array_keys($W),null);foreach(array_keys($wf)as$tf)$K
.="<th>".h($tf);foreach($X
as$W){$K
.="<tr>";foreach(array_merge($wf,$W)as$Xl)$K
.="<td>".select_value($Xl,$z,$k,$Wk,$hi);}}else{foreach($X
as$tf=>$W)$K
.="<tr>".($X!=array_values($X)?"<th>".h($tf):"")."<td>".select_value($W,$z,$k,$Wk,$hi);}return"<table>$K</table>";}if(!$z)$z=adminer()->selectLink($X,$k);if($z===null){if(is_mail($X))$z="mailto:$X";if(is_url($X))$z=$X;}$X=driver()->value($X,$k);$K=adminer()->editVal($X,$k);if($K!==null){if(!is_utf8($K))$K="\0";elseif($Wk!=""&&is_shortable($k))$K=shorten_utf8($K,max(0,+$Wk),"",$hi);else$K=highlight_matches($K,$hi);}return
adminer()->selectVal($K,$z,$k,$X);}function
is_blob(array$k){return
preg_match('~blob|bytea|raw|file'.(JUSH=="mssql"?'|binary|image':'').'~',$k["type"])&&!in_array($k["type"],idx(driver()->structuredTypes(),lang(0),[]));}function
is_identity_always(array$k){return$k["auto_increment"]&&(JUSH=="mssql"||$k["default"]=="GENERATED ALWAYS AS IDENTITY");}function
is_mail($Tc){$Da='[-a-z0-9!#$%&\'*+/=?^_`{|}~]';$Dc='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';$gi="$Da+(\\.$Da+)*@($Dc?\\.)+$Dc";return
is_string($Tc)&&preg_match("(^$gi(,\\s*$gi)*\$)i",$Tc);}function
is_url($R){$Dc='[a-z0-9]([-a-z0-9]{0,61}[a-z0-9])';return
preg_match("~^((https?):)?//($Dc?\\.)+$Dc(:\\d+)?(/\\S*)?(\\?\\S*)?(#\\S*)?\$~iD",$R);}function
is_ipv6($ja){$q='[\da-f]{1,4}';$if='\d{1,3}(\.\d{1,3}){3}';return
preg_match("~^(($q:){7}$q|($q:){6}$if|(($q:)*$q)?::(($q:)*($q|$if))?)$~iD",$ja);}function
is_shortable(array$k){return!preg_match('~'.number_type().'|date|time|year~',$k["type"]);}function
url_host($De){return(strpos($De,":")!==false?"[$De]":$De);}function
server_parts(array$bi){return["scheme"=>(string)$bi["scheme"],"host"=>(string)$bi["host"],"port"=>(string)$bi["port"],"socket"=>(string)$bi["socket"],"path"=>(string)$bi["path"],];}function
parse_server($O){if($O=="")return
server_parts([]);if($O[0]==":"&&!is_ipv6($O)){$cj=substr($O,1);if(preg_match('~^\d+$~D',$cj))return
server_parts(["port"=>$cj]);return(preg_match('~^/[-\w.:/]*$~D',$cj)?server_parts(["socket"=>$cj]):null);}$rj="";if(preg_match('~^([-+.\w]+)://~',$O,$A)){$rj=strtolower($A[1]);$O=substr($O,strlen($A[0]));}if(preg_match('~^\[(.+)](:(\d+))?(/[-\w./]*)?$~D',$O,$A))return(is_ipv6($A[1])?server_parts(["scheme"=>$rj,"host"=>$A[1],"port"=>$A[3],"path"=>$A[4]]):null);if(is_ipv6($O))return
server_parts(["scheme"=>$rj,"host"=>$O]);if(preg_match('~^(/[-\w./]*)(:(\d+))?$~D',$O,$A))return
server_parts(["scheme"=>$rj,"host"=>$A[1],"port"=>$A[3]]);return(preg_match('~^([-\w.]*)(:(\d+))?(/[-\w./]*)?$~D',$O,$A)?server_parts(["scheme"=>$rj,"host"=>$A[1],"port"=>$A[3],"path"=>$A[4]]):null);}function
count_rows($S,array$Z,$kf,array$q){$I=" FROM ".table($S).($Z?" WHERE ".implode(" AND ",$Z):"");return($kf&&(JUSH=="sql"||count($q)==1)?"SELECT COUNT(DISTINCT ".implode(", ",$q).")$I":"SELECT COUNT(*)".($kf?" FROM (SELECT 1$I GROUP BY ".implode(", ",$q).") x":$I));}function
slow_query($I){$Uj=driver()->slowQuery($I,adminer()->queryTimeout());ob_flush();flush();return@get_key_vals(($Uj?:$I),null,false);}function
get_token(){$Ni=rand_string();return
bin2hex($Ni^"$_SESSION[token]").":$Ni";}function
verify_token(){list($hl,$Ni)=explode(":",$_POST["token"]);$wj=$_SESSION["token"];return
is_string($wj)&&strlen($Ni)==strlen($wj)&&bin2hex($Ni^$wj)===$hl&&in_array($_SERVER["HTTP_SEC_FETCH_SITE"],["","same-origin"]);}function
compress_alphabet(){return
strtr(implode(range('"','~')),"'\\","!\n");}function
decompress_string($R,$sc=""){$ta=array_flip(str_split(compress_alphabet()));$x=strlen($R);$Zl=($x?13*($x-1)/2-$ta[$R[0]]:0);$Sa="";$cj=0;$dj=0;for($r=1;$r<$x;$r+=2){$cj=($cj<<13)+$ta[$R[$r]]*93+$ta[$R[$r+1]];$dj+=13;while($dj>=8&&$Zl>=8){$dj-=8;$Zl-=8;$Sa
.=chr($cj>>$dj);$cj&=(1<<$dj)-1;}}if($Sa=="")return"";if($sc!=""&&function_exists('inflate_init'))return
inflate_add(inflate_init(ZLIB_ENCODING_RAW,['dictionary'=>$sc]),$Sa,ZLIB_FINISH);return($sc==""&&function_exists('gzinflate')?gzinflate($Sa):inflate($Sa,$sc));}function
inflate($Sa,$sc=""){$Jf=[3,4,5,6,7,8,9,10,11,13,15,17,19,23,27,31,35,43,51,59,67,83,99,115,131,163,195,227,258];$Kf=[0,0,0,0,0,0,0,0,1,1,1,1,2,2,2,2,3,3,3,3,4,4,4,4,5,5,5,5,0];$wc=[1,2,3,4,5,7,9,13,17,25,33,49,65,97,129,193,257,385,513,769,1025,1537,2049,3073,4097,6145,8193,12289,16385,24577];$yc=[0,0,0,0,1,1,2,2,3,3,4,4,5,5,6,6,7,7,8,8,9,9,10,10,11,11,12,12,13,13];$K=$sc;$G=0;do{$Id=inflate_bits($Sa,$G,1);$V=inflate_bits($Sa,$G,2);if(!$V){$G=($G+7)&~7;$x=inflate_bits($Sa,$G,16);$G+=16;$K
.=substr($Sa,$G>>3,$x);$G+=$x<<3;}else{if($V==1){$Sf=array_merge(array_fill(0,144,8),array_fill(0,112,9),array_fill(0,24,7),array_fill(0,8,8));$zc=array_fill(0,30,5);}else{$Rf=inflate_bits($Sa,$G,5)+257;$xc=inflate_bits($Sa,$G,5)+1;$D=[16,17,18,0,8,7,9,6,10,5,11,4,12,3,13,2,14,1,15];$wg=array_fill(0,19,0);$vg=inflate_bits($Sa,$G,4)+4;for($r=0;$r<$vg;$r++)$wg[$D[$r]]=inflate_bits($Sa,$G,3);$xg=inflate_table($wg);$Lf=[];while(count($Lf)<$Rf+$xc){$yk=inflate_symbol($Sa,$G,$xg);if($yk==16)$Lf=array_merge($Lf,array_fill(0,inflate_bits($Sa,$G,2)+3,end($Lf)));elseif($yk==17)$Lf=array_merge($Lf,array_fill(0,inflate_bits($Sa,$G,3)+3,0));elseif($yk==18)$Lf=array_merge($Lf,array_fill(0,inflate_bits($Sa,$G,7)+11,0));else$Lf[]=$yk;}$Sf=array_slice($Lf,0,$Rf);$zc=array_slice($Lf,$Rf);}$Tf=inflate_table($Sf);$Ac=inflate_table($zc);while(($yk=inflate_symbol($Sa,$G,$Tf))!=256){if($yk<256)$K
.=chr($yk);else{$x=$Jf[$yk-257]+inflate_bits($Sa,$G,$Kf[$yk-257]);$_c=inflate_symbol($Sa,$G,$Ac);$hh=strlen($K)-$wc[$_c]-inflate_bits($Sa,$G,$yc[$_c]);for($r=0;$r<$x;$r++)$K
.=$K[$hh+$r];}}}}while(!$Id);return($sc==""?$K:substr($K,strlen($sc)));}function
inflate_bits($Sa,&$G,$Nb){$K=0;for($r=0;$r<$Nb;$r++){$K+=((ord($Sa[$G>>3])>>($G&7))&1)<<$r;$G++;}return$K;}function
inflate_table(array$Lf){$S=[];$rb=0;for($Ta=1;$Ta<=max($Lf);$Ta++){foreach($Lf
as$yk=>$x){if($x==$Ta){$S[$Ta][$rb]=$yk;$rb++;}}$rb<<=1;}return$S;}function
inflate_symbol($Sa,&$G,array$S){$rb=0;$Ta=0;do{$rb=($rb<<1)+inflate_bits($Sa,$G,1);$Ta++;}while(!isset($S[$Ta][$rb]));return$S[$Ta][$rb];}function
script($Yj,$ll="\n"){return"<script".nonce().">$Yj</script>$ll";}function
script_src($Ol,$ic=false){return"<script src='".h($Ol)."'".nonce().($ic?" defer":"")."></script>\n";}function
nonce(){return' nonce="'.get_nonce().'"';}function
on($jd,$me,$ya=null){$_a=[];foreach(array_slice(func_get_args(),2)as$X)$_a[]=json_encode($X,JSON_UNESCAPED_UNICODE);return" data-on$jd='".str_replace(['&','<',"'"],['&amp;','&lt;','&#039;'],"$me(".implode(", ",$_a).")")."'";}function
input_hidden($B,$Y=""){return"<input type='hidden' name='".h($B)."' value='".h($Y)."'>\n";}function
input_token(){return
input_hidden("token",get_token());}function
target_blank(){return' target="_blank" rel="noreferrer noopener"';}function
h($R){return
str_replace(['&','<','"',"'","\0"],['&amp;','&lt;','&quot;','&#039;','&#0;'],$R);}function
nl_br($R){return
str_replace("\n","<br>",$R);}function
checkbox($B,$Y,$jb,$xf="",$b="",$pb="",$zf=""){$K="<input type='checkbox' name='".h($B)."' value='".h($Y)."'".($jb?" checked":"").($xf==""&&$pb?" class='$pb'":"").($zf?" aria-labelledby='$zf'":"").$b.">";return($xf!=""?"<label".($pb?" class='$pb'":"").">$K".h($xf)."</label>":$K);}function
optionlist($uh,$Bj=null,$Sl=false){$K="";foreach($uh
as$tf=>$W){$vh=[$tf=>$W];if(is_array($W)){$K
.='<optgroup label="'.h($tf).'">';$vh=$W;}foreach($vh
as$w=>$X)$K
.='<option'.($Sl||is_string($w)?' value="'.h($w).'"':'').($Bj!==null&&($Sl||is_string($w)?(string)$w:$X)===$Bj?' selected':'').'>'.h($X);if(is_array($W))$K
.='</optgroup>';}return$K;}function
group_system(array$Pg,$qj=false){$K=[];$zk=[];foreach($Pg
as$B){if($qj?driver()->isSystem(DB,$B):driver()->isSystem($B))$zk[]=$B;else$K[]=$B;}if($zk)$K[lang(8,'')]=$zk;return$K;}function
html_select($B,array$uh,$Y="",$b="",$zf=""){static$xf=0;$yf="";if(!$zf&&substr($uh[""],0,1)=="("){$xf++;$zf="label-$xf";$yf="<option value='' id='$zf'>".h($uh[""]);unset($uh[""]);}return"<select name='".h($B)."'".($zf?" aria-labelledby='$zf'":"")."$b>".$yf.optionlist($uh,$Y)."</select>";}function
html_radios($B,array$uh,$Y="",$Ej=""){$K="";foreach($uh
as$w=>$X)$K
.="<label><input type='radio' name='".h($B)."' value='".h($w)."'".($w==$Y?" checked":"").">".h($X)."</label>$Ej";return$K;}function
confirm($pg=""){return
on('click','confirmClick',$pg?:lang(9));}function
print_fieldset($s,$If,$hm=false){echo"<fieldset><legend>","<a href='#fieldset-$s' class='toggle'>$If</a>","</legend>","<div id='fieldset-$s'".($hm?"":" class='hidden'").">\n";}function
bold($Ua,$pb=""){return($Ua?" class='active $pb'":($pb?" class='$pb'":""));}function
js_escape($R){return
str_replace("<","\\x3C",addcslashes($R,"\r\n'\\"));}function
js_escape_re($R){return
addcslashes(preg_quote($R,"/"),"\r\n");}function
pagination_href($E){return
remove_from_uri("page|next").($E?"&page=$E".($_GET["next"]!=""?"&next=".url_escape($_GET["next"]):""):"");}function
pagination($E,$Ub){return" ".($E==$Ub?($E?"<b>".($E+1)."</b>":$E+1):'<a href="'.h(pagination_href($E)).'">'.($E+1)."</a>");}function
hidden_fields(array$Di,array$Le=[],$wi=''){$K=false;foreach($Di
as$w=>$X){if(!in_array($w,$Le)){if(is_array($X))hidden_fields($X,[],$w);else{$K=true;echo
input_hidden(($wi?$wi."[$w]":$w),$X);}}}return$K;}function
hidden_fields_get(){echo(sid()?input_hidden(session_name(),session_id()):''),($_GET["ext"]?input_hidden("ext",$_GET["ext"]):""),(isset($_GET[DRIVER])?input_hidden(DRIVER,SERVER):""),input_hidden("username",$_GET["username"]);}function
on_upload_progress(&$Ml){$Ml=(ini_bool("session.upload_progress.enabled")&&ini_get("session.upload_progress.name")?rand_string():"");return($Ml?on('submit','uploadProgress',ME."upload=$Ml",SESSION_NAME."=$Ml"):"");}function
file_input($b,$cj=""){$bg="max_file_uploads";$cg=ini_get($bg);$hg="upload_max_filesize";$ig=ini_bytes($hg);$si=ini_bytes("post_max_size");if($si&&$si<$ig){$hg="post_max_size";$ig=$si;}$jg=ini_get($hg);return(ini_bool("file_uploads")?"<input type='file'$b".on('change','fileChange',(int)$cg,lang(10,"$bg = $cg"),$ig,lang(10,"$hg = $jg")).">$cj":lang(11));}function
enum_input($V,$b,array$k,$Y,$Wc=""){preg_match_all("~".driver()->enumLength."~",$k["length"],$Xf);$wi=($k["type"]=="enum"?"val-":"");$jb=(is_array($Y)?in_array("null",$Y):$Y===null);$K=($k["null"]&&$wi?"<label><input type='$V'$b value='null'".($jb?" checked":"")."><i>$Wc</i></label>":"");foreach($Xf[0]as$X){$X=stripcslashes(idf_unescape($X));$jb=(is_array($Y)?in_array($wi.$X,$Y):$Y===$X);$K
.=" <label><input type='$V'$b value='".h($wi.$X)."'".($jb?' checked':'').'>'.h(adminer()->editVal($X,$k)).'</label>';}return$K;}function
input(array$k,$Y,$p,$Ja=false,$Jl=false){$B=h(bracket_escape($k["field"]));echo"<td class='function'>";$dd=driver()->enumLength($k);if($dd){$k["type"]="enum";$k["length"]=$dd;}$uh=($k["type"]=="enum"||$k["type"]=="set");if(is_array($Y)&&!$p&&!$uh)$p="json";$qf=($p=="json"||preg_match('~^jsonb?$~',$k["full_type"]));if($qf&&$Y!=''&&(JUSH!="pgsql"||$k["type"]!="json")&&(is_array($Y)||!$_POST["save"])){$Kd=JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE;$Y=(is_array($Y)?json_encode($Y,$Kd):json_encode_exact(json_decode_exact($Y),$Kd));}$bj=($Jl&&is_identity_always($k));if($bj&&!$_POST["save"])$p=null;$be=(isset($_GET["select"])||$bj?["orig"=>lang(12)]:[])+adminer()->editFunctions($k);$b=" name='fields[$B]".($uh?"[]":"")."'".($Ja?" autofocus":"");echo
driver()->unconvertFunction($k)." ";$S=$_GET["edit"]?:$_GET["select"];if($k["type"]=="enum")echo
h($be[""])."<td>".adminer()->editInput($S,$k,$b,$Y);else{$oe=(in_array($p,$be)||isset($be[$p]));$Jd=0;foreach($be
as$w=>$X){if($w===""||!$X)break;$Jd++;}echo(count($be)>1?"<select name='function[$B]'".on('change','functionChange').on_help_value('^SQL$').">".optionlist($be,$p===null||$oe?$p:"")."</select>":h(reset($be)))."<td".($Jd&&count($be)>1?on('input','skipOriginal',$Jd):"").">";$Ze=adminer()->editInput($S,$k,$b,$Y);if($Ze!="")echo$Ze;elseif(preg_match('~bool~',$k["type"]))echo"<input type='hidden'$b value='0'>"."<input type='checkbox'".(preg_match('~^(1|t|true|y|yes|on)$~i',$Y)?" checked":"")."$b value='1'>";elseif($k["type"]=="set")echo
enum_input("checkbox",$b,$k,(is_string($Y)?explode(",",$Y):$Y));elseif(is_blob($k)&&ini_bool("file_uploads"))echo"<input type='file' name='fields-$B'>";elseif($qf)echo"<textarea$b cols='50' rows='12' class='jush-json'>\n".h($Y).'</textarea>';elseif(($Vk=preg_match('~text|lob|memo~i',$k["type"]))||preg_match("~\n~",$Y)){if($Vk&&JUSH!="sqlite")$b
.=" cols='50' rows='12'";else{$M=min(12,substr_count($Y,"\n")+1);$b
.=" cols='30' rows='$M'";}echo"<textarea$b>\n".h($Y).'</textarea>';}else{$_l=driver()->types();$yl=$_l[$k["type"]];$Aa=preg_match('~\[]~',$k["full_type"]);if($Aa)$kg=0;elseif(preg_match('~date|time|year~',$k["type"])){$vi=($k["length"]==""&&JUSH=="pgsql"?6:$k["length"]);$Ud=(preg_match('~time~',$k["type"])&&preg_match('~^[1-9]\d*$~',$vi)?$vi+1:0);$kg=($yl?$yl+$Ud:0);}elseif(!preg_match('~int|vector~',$k["type"])&&preg_match('~^(\d+)(,(\d+))?$~',$k["length"],$A))$kg=(preg_match("~binary~",$k["type"])?2:1)*$A[1]+($A[3]?1:0)+($A[2]&&!$k["unsigned"]?1:0);else$kg=($yl?$yl+($k["unsigned"]?0:1):0);echo"<input".((!$oe||$p==="")&&preg_match('~^'.int_type().'$~',$k["type"])&&!$Aa?" type='number'":"")." value='".h($Y)."'".($kg?" data-maxlength='$kg'":"").(preg_match('~char|binary~',$k["type"])&&$kg>20?" size='".($kg>99?60:40)."'":"")."$b>";}echo
adminer()->editHint($S,$k,$Y),(count($be)>1?script("fire(qs('select', qsl('td').previousSibling), 'change');",""):"");}}function
process_input(array$k){$t=bracket_escape($k["field"]);$p=idx($_POST["function"],$t);if($p=="orig")return(preg_match('~^CURRENT_TIMESTAMP~i',$k["on_update"])?idf_escape($k["field"]):false);if($p=="NULL")return"NULL";if(is_blob($k)&&ini_bool("file_uploads")){$Dd=get_file("fields-$t");if(!is_string($Dd))return
false;return(JUSH=="sql"?"_binary".q($Dd):driver()->quoteBinary($Dd));}$Y=idx($_POST["fields"],$t);if($Y===null){if(!isset($_FILES["fields"]["name"][$t]))return
false;$Y="";}if($k["type"]=="enum"||driver()->enumLength($k)){$Y=idx($Y,0);if($Y=="orig"||!$Y)return
false;if($Y=="null")return"NULL";$Y=substr($Y,4);}if($k["auto_increment"]&&$Y=="")return
null;if($k["type"]=="set")$Y=implode(",",(array)$Y);if($p=="json"){$Y=json_decode($Y);if(!is_array($Y)&&!is_object($Y))return
false;return$Y;}return
adminer()->processInput($k,$Y,$p);}function
jump_input(){$_f=['select'=>lang(13),'insert'=>lang(14),'search'=>(support("table")?lang(15):''),'schema'=>lang(16),'database'=>lang(17),];$K="<span id='jump'><input type='search' form='jump-form' name='filter' value='".h($_GET["filter"])."'"." placeholder='".lang(18)."' aria-label='".lang(18)."' autocomplete='off' autocapitalize='off'"." role='combobox' aria-expanded='false' aria-autocomplete='list' aria-controls='jump-list'".on('input','jumpInput').on('keydown','jumpKeydown');foreach($_f
as$w=>$X)$K
.=($X!=""?" data-$w='".h($X)."'":"");return"$K><input type='submit' form='jump-form' value='".lang(18)."' class='hidden'></span> ";}function
search_tables($I,$mh=""){$_GET["where"]=[["op"=>$mh,"val"=>$I]];$Dj="<ul>\n";foreach(table_status('',true)as$S=>$T){$B=adminer()->tableName($T);if(isset($T["Engine"])&&$B!=""&&(!$_POST["tables"]||in_array($S,$_POST["tables"]))){$J=connection()->query("SELECT".limit("1 FROM ".table($S)," WHERE ".implode(" AND ",adminer()->selectSearchProcess(fields($S),[],$T)),1));if(!$J||$J->fetch_row()){$Ai="<a href='".h(ME."select=".url_escape($S)."&where[0][op]=".url_escape($_GET["where"][0]["op"])."&where[0][val]=".url_escape($_GET["where"][0]["val"]))."'>$B</a>";echo"$Dj<li>".($J?$Ai:"<p class='error'>$Ai: ".adminer()->error())."\n";$Dj="";}}}echo($Dj?"<p class='message'>".lang(19):"</ul>")."\n";}function
on_help($Vk,$Sj=0){return
on('mouseover','helpMouseover',$Vk,$Sj).on('mouseout','helpMouseout');}function
on_help_value($Xi="",$aj=""){return
on('mouseover','helpValueMouseover',$Xi,$aj).on('mouseout','helpMouseout');}function
edit_form($S,array$l,$L,$Jl,$j='',$I='',$Yk=''){$Ek=adminer()->tableName(table_status1($S,true));page_header(($Jl?lang(20):lang(21)),$j,["select"=>[$S,$Ek]],$Ek);adminer()->editRowPrint($S,$l,$L,$Jl,$I,$Yk);if($L===false){echo"<p class='error'>".lang(22)."\n";return;}echo"<form method='post' enctype='multipart/form-data' id='form'>\n";$Rc=false;$nm=($Jl&&!isset($_GET["select"])?where_columns($l):[]);$Jb=(count($nm)!=count($l));if(!$Jb)$nm=[];if(!$l)echo"<p class='error'>".lang(23)."\n";else{echo"<table class='layout nowrap'".on('keydown','editingKeydown').">\n";$Ja=!$_POST;foreach($l
as$B=>$k){echo"<tr".($nm[$B]?on('change','whereChange'):"")."><th>".adminer()->fieldName($k);$i=idx($_GET["set"],bracket_escape($B));if($i===null){$i=$k["default"];if($k["type"]=="bit"&&preg_match("~^b'([01]*)'\$~",$i,$Zi))$i=$Zi[1];if(JUSH=="sql"&&preg_match('~binary~',$k["type"]))$i=bin2hex($i);}$Y=($L!==null?($k["type"]=="set"&&is_array($L[$B])?implode(",",$L[$B]):(is_bool($L[$B])?+$L[$B]:$L[$B])):(!$Jl&&$k["auto_increment"]?"":(isset($_GET["select"])?false:$i)));if(!$_POST["save"]&&is_string($Y))$Y=adminer()->editVal($Y,$k);if(($Jl&&!isset($k["privileges"]["update"]))||$k["generated"])echo"<td class='function'><td>".select_value($Y,'',$k,null);else{$Rc=true;$p=($_POST["save"]?idx($_POST["function"],bracket_escape($B),""):($Jl&&preg_match('~^CURRENT_TIMESTAMP~i',$k["on_update"])?"now":($Y===false?null:($Y!==null?'':'NULL'))));if(!$_POST&&!$Jl&&$Y==$k["default"]&&($k["default_sql"]||preg_match('~^[\w.]+\(~',$Y)))$p="SQL";if(preg_match("~time~",$k["type"])&&preg_match('~^CURRENT_TIMESTAMP~i',$Y)){$Y="";$p=(in_array("now",adminer()->editFunctions($k))?"now":"current_timestamp");}if(preg_match("~date~",$k["type"])&&preg_match('~^CURRENT_DATE~i',$Y)){$Y="";$p=(in_array("now",adminer()->editFunctions($k))?"now":"current_date");}if($k["type"]=="uuid"&&$Y=="uuid()"){$Y="";$p="uuid";}if($Ja!==false)$Ja=($k["auto_increment"]||$p=="now"||$p=="uuid"?null:true);input($k,$Y,$p,$Ja,$Jl);if($Ja)$Ja=false;}}if(driver()->primary!=""&&!fields($S))echo"<tr>"."<th><input name='field_keys[]'".on('input','fieldChange').">"."<td class='function'>".html_select("field_funs[]",adminer()->editFunctions(["null"=>isset($_GET["select"])]))."<td><input name='field_vals[]'>";echo"</table>\n";}echo"<p>\n";if($Rc){echo"<input type='submit' value='".lang(24)."'>\n";if(!isset($_GET["select"])&&$Jb){$tc=($nm&&($j!=""||adminer()->error!="")?" disabled":"");echo"<input type='submit' name='insert' value='".($Jl?lang(25):lang(26))."' title='Ctrl+Shift+Enter'$tc".($Jl?on('click','ajaxForm',lang(27)):"").">\n";}}echo($Jl?"<input type='submit' name='delete' value='".lang(28)."'".confirm().">\n":"");if(isset($_GET["select"]))hidden_fields(["check"=>(array)$_POST["check"],"clone"=>$_POST["clone"],"all"=>$_POST["all"]]);echo
input_hidden("referer",(isset($_POST["referer"])?$_POST["referer"]:$_SERVER["HTTP_REFERER"])),input_hidden("save",1),input_token(),"</form>\n";}function
repeat_pattern($gi,$x){return
str_repeat("$gi{0,65535}",$x/65535)."$gi{0,".($x%65535)."}";}function
shorten_utf8($R,$x=80,$tk="",array$hi=[]){if(!preg_match("(^(".repeat_pattern("[\t\r\n -\x{10FFFF}]",$x).")($)?)u",$R,$A))preg_match("(^(".repeat_pattern("[\t\r\n -~]",$x).")($)?)",$R,$A);$x=strlen(isset($A[2])?$A[1]:preg_replace('~\n[^\n]*\z~',"\n",$A[1]));return
highlight_matches($R,$hi,$x).$tk.(isset($A[2])?"":"<i>…</i>");}function
highlight_matches($R,array$hi,$x=null){if($x===null)$x=strlen($R);$K="";$G=0;if($hi&&@preg_match_all("((?|".implode("|",$hi)."))su",$R,$Xf,PREG_OFFSET_CAPTURE)){foreach($Xf[0]as$A){list($Vk,$jk)=$A;if($Vk!=""&&$jk<$x){$Yc=min($jk+strlen($Vk),$x);$K
.=h(substr($R,$G,$jk-$G))."<mark>".h(substr($R,$jk,$Yc-$jk))."</mark>";$G=$Yc;}}}return$K.h(substr($R,$G,$x-$G));}function
icon($Ge,$B,$Fe,$bl,$b=""){return"<button ".($B?"type='submit' name='$B'":"draggable='true' tabindex='-1'")." title='".h($bl)."' class='icon icon-$Ge".($B?"":" jsonly")."'$b><span>$Fe</span></button>";}function
copy_icon(){$Mb=lang(29);return"<a href='' class='jsonly icon-copy' title='$Mb'><span>$Mb</span></a>";}if(isset($_GET["file"])){if($_SERVER["HTTP_IF_MODIFIED_SINCE"]){header("HTTP/1.1 304 Not Modified");exit;}header("Expires: ".gmdate("D, d M Y H:i:s",time()+365*24*60*60)." GMT");header("Last-Modified: ".gmdate("D, d M Y H:i:s")." GMT");header("Cache-Control: immutable");ini_set("zlib.output_compression",'1');if($_GET["file"]=="default.css"){header("Content-Type: text/css; charset=utf-8");echo
decompress_string(')c(GViDWPFloQuDeeQUO^DgIF+y?4O<cX<jDcJA*[iuQ/YeF96jOuG0x[iu&n>{/Lt(peel""twnUSV4BjfRQHIaBSj#}4}^YKK<$BQMFP!+g0;Oaei]~TuoHWgJWsnlo=Q<zp
uKaG7hs1<!+Oi==O^}->/9Ea]~3synPV<Bm<c_L,Wm<:hI3>D]aslZ$SmG>H4Jg&]_G3uM_JP:Uxi;FAxIn_^J<D92mCE[jOq`wQHqqX[abvndl6
BuYT?K{gCgwCMO.[Bh>G.8O8j4cIh5,JaCXgWkoIQ!Xe%"4xCJ:#SsY.cQ)wF)[oAV@<X0jd2+]KMoD[>B4-v8{,,5LHUM34%n.ryR|:FR{0:aICtMI@=)$E^(E*:+o^~E%/JJVY<6`t<36)7mKyhI2:4Q%)Fo6^*oXn"r:NoSCF7=8WtpI91EqD&q]%mr`%zJG0Us@Lmi0lzD?Jm_.!%96.
05-6$9gJ5ax@d2@W#%4dOJ)dKrIhH<fII!d{G[[I[ajMju&sY5,h-_prPbj1%#EWXF1Gq.K+lD:sy4U_,<r&5^8e0eNI+ZclG?lfYe9UG!7:$;LSenK}0zA}Hr"r6Hk&7{RDK%2"Lqg8d<iC84Z1HzadoTQIv^Nm637v.T[>ekSylqlA2,Sd0UOW[GOnj]?I(rr3D?<fp#f77<J++3-&%V.~ZnmNJH[y]`-^0uG@G4iId}ogQQE
<?w%giV}f@vlXb
MvCbX8f:=d3Ax]qKEp-m^PAQ60knO9)+,(K`(k_*pRZtYK2oEe>T<T19
8/KE0QRqMQ2Zi{y|s_*Z*3nf*SKkX~pV^ZNE&eF+E=*;AA"3>99[b}$CN/W3C*?dXP.!6E:7&
8DN`6p1]rtfE4<_
f(P[Ux2ry0nf<PY]XTU^Ll=8vSj8kmWn;8oo8dfJYdbKvrr6d%L0F6vmh%?=RDtJ>od.Kf_;-K&lem4.[s6-U8?_qZ!30>e
#,<5F60=.DmmVj*!6Y,vLqPc2443S*-I32v==XWfqK[TF2if,l72YBe~P:GUq|
X/rlx#"KguG#c7PC`orer$85!$5Tj8oa_"6XJgGlS7}9bUBF
:+9e"$IUt8G/YUY$<R%(D.F*RHQ:R>7?7T
:;`qB5t:65dN2oNk|;n3M^iUQN&@e-?9zZ?.b`%JIj8_J)
`cMhjz
][wofYiC
gdGrH?eQrkjyw-N|Be##pH#<Lc>6W5y#!tpHi439wyIApL)uX2<QNy,BPQ4}75%o0I.;0i;.J%(pu9KQ^{&h)*yu9S-q@n7`rr$s$qf78+R|D,B"/R"Sd})z=(Ed>Q,IpF&r#&g"P}1G<Cq&*"[f?fU85I0e::"@.fa;1W7q(QoXN">i)rx,jnB>]4-}`5EFEN4C2Z&IW"dxGF(]u[$EwudHf#X>!zsbDN31mN7/?E[{/U:1;Zw/e{YysExxYZM6eH,KIC1x72,.aQ"rHSs99nJ%d
Nf7^n6N:mxZXNKlGB4T*hRa*>nL-ZO^pl/$W=|^uQr`Pd"B;
5Ztg*$}E[pbUg5NY@=se`iV;,T0NVF7p,3`HFXRCH"j%tYQJFf~)h-uKw4BIUbI,&<}AFHP4ApY.r;;
0m?fQ4<mpL)wya|rpAEHX6"EK.xg.u:X]QZ:I>Q:_e*oVAtEIG8Tw]6#ura,4q,yjoUK{2x2Q<s8V!8YX_QZgJJVf!wdV]qWh?6^^48=msu1g(B%jO@Dv/krFZ<gQ(h$6BBa%/]=1Os^zfTZMn684",4rZmBm6f-)1Q!p%D6-azWWSqrT0PgSB90R<.2nK~x
@oln1hq7O+Aq%HS^!j31w6P.*!P1Fuez2Hg2F7[wTUAMI[!7daU^NVgGj,(*sud9I%PQ:?as)ZeRjm"7P!3F7)7cfrnHqB]TUQn&*~?yBd/f*H:J]~6,#9nu3646kl/VY2-F"pVVvb/4Lp@yY>^%1i#[
R#?q]:E,DDTcKxEsah{FO5ql6##D.^U
9lP7cB+#dtG9=_ce&gubW4L;gi_v{,[Bu/ze2=6C3f0v;.gnQ+=Cqy>Wu7aS3m`=/9eotIE"WigNR6W[xiMjqP#7g)xry3KMzUQILw~5o"/"fVz]8&i4~"H@}!v^cIlk>nf(j00GV!c%w0u3N[XQ
4FCk-&%,qxg03ekJnCA/fJ*AGxq_6O8@)];9={1=b&UTTX$uBrk%#QoM:r&huE`/FzQL%NbKRzbMiAQN1Ty)!IWWFXDRh#D$91F4
aj>R#u`<W4t1Gle.GCy3hYOE$`:H]m4pBN@#9c?>~nU
@7-Ts2bRIB}*[NjBCVhMH5h.+HLiA,7hUq{H!:=di6gt-W.qJ_sHC5xy5P%LOiv>bQJ<Z?HnK;:0#8c.~brLL`#,5i"u]n~o<#llm)#vxUI2%yZZJhA<;wp.UB3bs3?6)>2ZI%qQndQ
T]5gzW2-n?gm@"p)H<w^@Fw?@2[KO<H@NPr9x6J2WkpFe#_:`sS;
GXbLGn+r)`Eo4ey<#;J%XTCwn0,>=p[>U_a"J;kW/pDY/_x_#)w-v7s`C$?Nlw!-H=ZqKs
`:vt@c?@J.4:qc5ZZgXGjTRuV45fbr?[%$Hvf$MkWC>ULwvjWX1Z9?~XGV,[XDs?o?GgmHN0_X
L^]0=@$D;[IS8u/J_#n,0"_GG[WS3rWgE=3dmk`L<$?
THTnl7Rf#X9pU5%{6FM8t
I"gBZqYQyz!f`0z#-o%5vUX*dsG.A]a_0M%"K9)Qw#e
mHtqBU79kPRdi|e-EZp{H|_&7)/
N_I.m5%,Z0o/OGXvnRm#[x6ekMvnjMM3UUP!TBn1O![*hz>"Kr1]&D
W
Z5$v%dUWG=7$;-<ECt^3+%DW=XK:
1"K0qn_2.@)LiPG_n[^PVQqCWQ`==P0+jkvK@1KknKh.ZwoeA6
~eznxnCbm?Mwo.#,*,qM37xV/pIbYBwnSQXS>oWa5xkV+W
xb92pkfK,yb9[PvzK|@1rjy2R(.Y;"x"^5:&T*TqJDr%=@qh_:UzXhcD!0WGGXZ;yEhiFKUTJ*Kk8#wWEi"Mc@aVQY;h8#n~=O$i2A6b^-g0Z?)E$qWnlMSRpkmM(mVM`cp&LSsrxAssM"o(_.&{uj1Xcp2GCsT},D0p+JVt$a2<WI
fmg7|`7/[LodN6i,FG
Q_??cJuY,CbYEVVtJx:2vlAyr)N!P)bs2PMq/jUtW.SQ5z$axfc5c)RwY&R"IqTc+FbU55Jy>*y>j
qeskK>9ywq93J2i_3{+-9H6gB(dNv:C0"!b`d2,:^XdZ[jbQ(O%~EIXlv<xqlWr2DgXucm1h/pDKu_2]8c(m!>O;3g7EaWUfEM;VJGF~86X%DB>~Kmc16H]prlDLk?X##s*OJpy/^M2(Ft=+=]M~rEWLI/(Ed`d-,gNPb3UZ#r[_MiN@I0qisyAblwd1>p(*@od#I^OxQMysaxAt^Pw2;txV)Vh}oeAll&+33dRQBmh/vH(B@rt.Lo!(^Tct`z?^C~9Q&xn2/KRZ"rh+?]s,QS>XrDPIDS)Pp?5U!K1]qjZ_7tadl)(w-8F~->nbf>=;
T*5>HOv^S*De*8<5mnd9QO})f+}L(vmCc7r2=r[wa[~;NWpr<ZYgB"O[n_H!b<Fx_N6Y^nT
1D++zt@cqt%Fpi8ok7zmFDkhpZGATQv]O##sDJ>P|&)lX6(1p5iU]AbU25gPwQ9hCX$xu7sVPdrG5@|CG*]*d7fsUy|tXV3Z<o_QFu#l=vfIBEIl,MWlNkGc%kS1NI$!>tP`r)/jwQJ0Mmz+t$uy#lFKoS>fV88!HKxp+=qR<(6ZyH>m|pRmAw,a&Z"aE6pVz/fW0DEr0qr$$sEB1i_k15[L9S>/iAS]NV-74b>Xd+.gv>>0qF6Yx6[g2_A9b;fX5Hm,Jojgkw0"rWp9iC`l<1h+z
QY"cvdCodF)?W,7v|ce>a,9:1y&E*f*$SqJE&Pm?nZQ%D#xo8SXyNj#ke]eN}tE3|AyB9K-+DA><h1(jZps!qH-wO+@ABI?jd/*<J_B,@<HcsUx56fADck+,(Ft.`h
0J1^GL;Yws*)pU`J
Y^N&##tKUjZ9}WYO~q-a*4=misg7^qV_sdlZ{,I_Kj]urbQktoM^6`BH@LttF!>Rtl)FqHveX!0T^[#A7nsg58]a:;>Iiiu+{[OQG5z9Wy_-{!3jE4(.Jl"yh/N>6bi1`xO0dK00KndG4-+IOC9-i
MtAK{J_F]^-[_K5f}*#W8s">W:?;y3u8+SZ65SeUq:K8>5EuOf6,LB,AZ/TF.7wF%E8refF-oEV/x]Uu%,[9MaYdbpKG_;BeQUW?Gd4Z:Qljb*A00N`(zi:9#0M/0sj2rAKk0W*/I$q7+RSe{:"yrN0S8:{YiJ!5KuSIqBcB(_f$YnJAoqCJHy@s#%m(6UjP3oO;K$?WZN;.eN@"suLeyu7Om:3I>rG/!Bvka;56`hT*ktV*xWXZ<H$eqt$j`ovPRn,.pNza>1#/Du5#nhVUr2h8dG-TUlGF(7[Y/TuNOA,^g4edCldg.MkqwVfB%]WD~e#+h#rwG"md(2yx<,+rk*TmtNIjfE8Lu)oyywJ.BR(b#Xdc?gTHmG":|eN@RD+AX]HhoQ"q[n#vLpg?jy>`s<Wcl.d3>PALYJ[tSZXhc?|?N=S^J0^RlZf8K:f?mFSc"n0lm`w>DN@;:rG0=["rzTT(Opk?6O}HNEYcgTP@hR=>TsK;<f]Te*nCqKRpTo2VpIOSI!+6W>k)7$5v%:#vXS^=M(qJYFR+j82YKu5YaZI*{Xz1IB^:M@=IHv
yl#HhmP|9;sbiw[b+z&^Jcx!C"(|$PL:y5eIHy(GVXQjsRN+z"WT;ln$,`qmvT
G"r@)>o7}#E');}elseif($_GET["file"]=="dark.css"){header("Content-Type: text/css; charset=utf-8");echo
decompress_string('#OsbOb3V?!K0U*,j#-4P2Bz+35Y(O]|GIGFDsyf"RV_CWG&(<hG7poe1|](vZ=6gKb*-e*bfu`XNvNZUFTxP<kqOjr%%43Ge]*BE&fsS#$XGQs=jy?$Jqw)[=$pZs!#`BwhTS`Hx]c/
gWB0SBBXi)^FyF(MQLF,

CntAU.ADCkT^/<4hx@Sg^
Q:{DP1JO0$3OTgwkiNq>)k;xr&Qh*bS(@Bze[?PjZu!*h&UmI7<lxWc9)SaQvxR#;%$<pQAd+6,HWq@]vu3^lY1Y-Ns9y3L5H!=QP`I(rW5Hmx2spr4^XPbOa]@XKH,y^@Lq?=.-z7}qzeIF=B7yM-[7f*y?wDLK<WkFEA"t,#vW6>r<#Kf"]LY,kcXWxcX43
Ass`W9ARbvKD)]-@s[:$!rwYav_$?oR*(xrD_R;EA_gOpnVg]m(S7@|g#&qK8`wv8>Ve+uJAe<BCTZ=x251_N$KrVP!Q@9e&?&z={f4CNVgErN_i?URd=Xht|Qr-%P%uCSWYu<D86`]A3;1;d$x"Gm))J17Q
ZpWmu{G[:S:^$855HJcKZKE;S1-dlyr~:<jt
vN|yIqN`"?)$N>~l|SM3|;g7*iHMqkDXK,u=-Hto:2;IM[pN!44bS5#B},0<$3}je*,c@B7eav8x71@N{#iT(Z;#k)kUdlPj<1JMoyDm5@QZU5N:f5nPG96r~P]]M=:)mv=gMBhrpK&S2geLF@mf&uke2lkXlf8RiG~[JJkKov&yU$W
^-NPh_0Dd/,;3Lh5Xqqi+oH&|*hdQ%wk_U3(QJAG!:|Lxc<M4!tXBPGbzHyeN$$4U![h!BOH|/uZL0S@0?`M=qbV;Bk,}@3+n@Eq"FY;GKX`tx."s9E7uY,[6Rh;.v
(<8kBLH"Ke-/4^wv
dI2k`b#;@i+L}<oMML3kc
T*|N]?c(A]J!zj7Z6v?+[v"xR^qVr&HXOk_>=2=n10?w,o5J{Y;tk.Fnt^[!s$xmrAHN.V+S6?wVou8,Nt:OJ3#T6');}elseif($_GET["file"]=="functions.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string(')`KbOh%Z51pK,ikTs?)"H;V,IIr:rC[t5,_F@ncm`@yoj3"_:"vA_VBRR$RI?[f_[w-[fNe2X4^yyl=Tq
x8x"wGoLxJJW6("@rvP__?ee$FXD
,"hNFt[01(c0@O1M
7cgR,9];2Vqh$;omxg<Z1+I`g40]
N"NMpph0J>.4woWEa9x,H~KyMz)^$~&=7y&,)3Zi/:#LuN9`cwOcNF<?p+mWOvqk^)lzHt%*ysfUs!_&74]IKI[=7l6yD%Ojl.PWvS,{1$@RW%HFpi8pXIotu
9vqP3l
9@k@b"CyS)^]UvEFq)f"lY^5p7"nPgWQ|pw)Me6V7oIeN2NFbY<NqbStJb7Y/
.1tWaHzr=-GDr&>Go;tQ.BK^T*:x^0PT1y1DsH*Ok=QJ*/~dv*qfQbO(X(XUDZ&"5,P2;yGI)3n2<9R_CsTh0T!%bPMYYTuaTDM0`+(IC/M>Ypv60-@gK7Nie
gFAOe]e__m8_~"l^9hki:Kc(#BF92R-4~W#A5_>QMyFx"hZln3g`T;WJ(ArvB=^V5?XpDYVi6mv_S=LnA8NT2=F=2o&v{X+mYJXnTc`STxNxcIF`+p1uuxaXiV;pE7Z7}5y.LFYknDJs1Vv7h_RQvkg#>M+odggKSiS2@[g/)6IBFW^%bi^PMv/l<MSO+1#T@&^*61^B"
7K2vVu=I.w#DxX|7Q%TUVc,CdL7;*;$(Xi?QbS2vl%+,e+Y,<goAui+:-iO-h/H;?1O/W%!AwZ7*&_y@U9:1otdYJ)5B};Kg&kZpbtxOm*ubdOP/awC!L)Kd<NJ[@d&rgb+(ojc^?S};RQvMZQ8qPeTUnE}3hA4WaX$Fb6[w7#j.|M^<&a8`(p2mPhBA?brn6`gKMc[:v=CJ]3aP`;")-8Xo^yiGyc]PGjFD`N~69p$di
LlR!SStMMcS>5&VM#cXL]FCfd
bNz/a,:Zr6([8BbJu1fjKHrj9Ea(;?qaiOr1^>nWp5)8e,{xGYpdr^%qs)
cLthctKR;6(sk5h$xbP)C]
@.:.J&$k;#GpyjqU?N1s>)=]GMKF-&+TQOhc,NAfX9N:&&2d)+CccK,KG`ptmluSbEVs+AQB#W1-c&*Ut/2m8#YSB]!#39x9TEM6RY
vqDY7Xw0wvfo9Y.nT9GwVR
%+UVSjIw$&PoJ7+5IYF:Qr+m2+:M`c<a6`AB!wpXBU8_5!^$-*6%i8:6$>)>mu4N9!Px
`Ga|m:>qTYNg9(WiXNAFl7lzYn97$]p{K,@*$WyQ,"#G=biZ[_g`wxNI`ACZm#
0!/$.$kG0pg`vU"y>KXxvwLDXT+&bTDeBWg5>j~]G,z@_AcBsWM"HW,=7rnR0TrYs4_HJCaye0FVbbAZS$
h6U"E-MAI
_GR1Olah,&WSed$fUtSWa%Osh@0)C8
iScU(]c?C<mdfbb9>+{8m:|Tz7ydRYzhX%5Q]XaMm(ypvytUeJ-n1K}yd#n(qJ]y^K{sd6km2=7eBLmPGeiK<al;LuBn}^X#Ip+IIlrV-Fn=jYG*sd$RvO]:[qQLeX~"i2E,,_mlwgPXkK*0EKkccF,P!bsOE"`XDEKGgATQ?9B1g9bJc
KyME)+LwPWk]SED>4oTJ6<%WlaYdOu2;I#aX#XStlD)=@>>USXpe7oCF/Tk@?6Oel0guR/k>]Q70<Y#45&5LE<>3f]#&U0?f!`/Xw%4
jDUJpWS>28V5T=M*~C9B?,Z(_&98ini6R$;@cSF"a)}sN2&c/Dfjb9GwNih<6!lhl-:[rF.cPo4&nP29{AI$m+r4J_B3HS#cQS{J=uehbK=b|.e;f3@6_IAGrGy+G:_pXFo`^_=WoPY>AOEW~/h8F/y]bQ&dc0HND-|UVbKjWeKq?dh+Z+(hh6Liiivq4H*i~Oob;sp"&`Reqy6%(eZIDv1ymiLP
vTh@ortB=K&}0ithe#BmfgXq(WjkX
G)*fd2f_fh@Pr=3PDhsda1iLIXM&ww16Q"G6gZ;YLjs>j?,.c~J8vma;6P)koE-)y]5rmv_+qsYk[Inzada/2JtMyc>fKIc2Kqy<Jl2VS?JoG&
!cpVIMP[~c^Gm1Fe>j6DN_Wdg$KGR*>5Z+_O?UXc_e)lmnL0t6}S~(A]qDR"t%eAXlM3>,zfJ0vZpp$_dZ,,zt..wTFU~!r"s8522AgB+>YDDI4T]lnolcFU;Lo]^;Sgp4Z(c$0oW=ZOP1PNvY1^?4q;l-ovUs<,1Y^8D%Rc)5dB!&9[.EeM^1mT1)Bg1/_jv<RllYu^]hurh)VlF>>ttiu!_&B2R-#(h%D#]Sw@g28+^i|"YB!_cBEa,fz)Ckf@&`ukf+#^x1MBv31,4d7D#yCOdVLZeq{<]2w*.+$m0r#3)wd)#<KJqOvs_73
<,?Pf]r2S]OK5;/-DX<u#
Uvc,ZX&DnNq(t2,F>#0H2ak.^"Rr=:&r~(4yuU_OIHq#YaS*=?c[dBn+
vpX3=v1I!Lg%k)tyCMRvJI;dxvmcC-M0/tJQkmlu!S>joCKgbh9v/iY@S
rB
R9p".6dPEe/KZsh8dC/C?S]5d2aR#d+`mrV1JYyx]6<vtS>lkU]j#t
j(vHx:=@HVX
/Fo@E#qrOe.ZD^"+$]DC#_&FHjMqN]yr$Tl"49j5e;A5A.V0P|ZiNbS>gW-`&PPr4H=Q8I&//7z"6sxM%_NYct,ofp*P#Lmi#j;__-wIqO=na1rrw~8q!5=m,0q$#M0,,X[W%/_HR#k6JTao6`wf@(
)z(UsmzkY_@LwUW$c:OQm9BorP1]/_y1,%yj>@RU*F}bN>e==
T)}S%^43Ilb73?E`1hGL`cWhPqH6I.GZ*CvI`/N0/i`)H9A#]05.F]A9Zxy[W"zTj#U8fI5P5UGUzSGNIN?.V
Rt537;Q-b=Lv>/f*$HQw;"DtT"pl7>.FpT}j%JVv1Cz-4<<hL#1o/)Mj3i;,qogAC=qUD
qn;Hnx(Pn^.nDht&*M&k^QM.rT
]aGhkf"`3)A8Yu2L*VF[R(nhV>=A.&giZ1rC<;l8v*Q=fn,IRr83MGO,-Rl<ThcvR;QSk(J--DWLFoyg-M#n?Z+kpoG<MsC^.s,(,Y=Zhew%(Aep^L4*39Cg3q<:2(>(k7O#
l%5*swkC<83^I6JVG
~wWJK5&x|d>3HnC"A^:wKRXbH;kWg/O6t6G4>sW:
vLL!W#D6_#CyQe+;$$JaCk<"0#RWu?mJ2elz9{U%lCxXpoM[q_lSsOwr<(yJsXlDN`nZ1%lIFW,9g%<"lv_if&xG`qdAcd.df<iI)H#~04XHr>NZ/Hdx!U1c"%y!RPXl1[3,btUAxpn3jyxiM3W,wJW7lE72G}8ZuZs7K)w)4k(%hXvN"RN9/Ts%hQ<~1t#O<>SpcG%Zd-ZRj"gFN:T:U=)W8i8omD0riCX7)>BJSsRV13%NT~,YYI"p$Vm@:3.>HiPv?C(]6#HCAky71lRN34kcb1ts3eCzEDY1=Ij*kDEU()rU/:WVj1WW821:g+h<G5cui=tO_~[XQ#nzRttfvJ55=wIflTW"6#&z)zCj(VCqR"VpNnR!b@Y_-<.Rr<M#NzSCx)"K8IA#+*Y6l},YeY_WB[[5Q5riJ4Ib*+Vhj(TI0,G$.xx*:t)*fbqsL0xyG`,]UlBPhm8;nZ;qpFz)t_tWw$M~H0feaG%961uRdKm.gPrPLT-
BIqbnzD<SPvMy{M,UJy~+|d!m"y<Yb
H.p%T^I==y
=@cSDmTo`NYgVi4FC[_j]v[C9kmgi`46.IiP8hQ^DH-mh?!]h=X"yUW=Mm`@5v*;IR(Lw3cse&l%Go=$tn0
n5Rxr>Sm#:[|;Sx>F$W
P4r9&RjKP2>6P~
7&Ni7^%aWmuamqU>]y7t[NBI*xZg,i#_v.J<$#gj3;"4/A0RAq5[#7+f%&H:(ww0;!
u(BS`7jmqF0ft99g=`&*?t)BZR`e+ru-f@"<c.o,QH<UDe0xbptroB92=sl";.yMrNJ(Y<WYf?Ns*FL|x6%?j`p~x~q*%"K{;"uTA",b,8>ah-`UiT1,E$iRiuDGQeqL)#;WVe%wlh!8fIH&Dz&Yh/$zG}_($Dv)nAJ@v/cu$"_;u/i~gKNhEf.x?:x3)q7)tgnP=2)xcBs"Dd)W2ycImsMuJ->$AUd6Sr)Z]MkL>>F*G[HK*=]"i{$tV0N->a`N9`jBMbVmhDhYNZ(?b^G9#7:~1
n#T~BMH^lJN^9rmJbMJaa!G}W~K$1zP<]cyHiUC22K[_I.G&X
K"v5Ha``!gqR_d=^s6Cup6rE?Fc~#">Boj^zcoh7,Tx%wq-B/m@(I=bu&Ia=O>e.Kye:CyoTwuv25$CE(wB;]]pemQnJ:rv{u9XVlsDmqxG_Uz]912RZn060Z3gEDyo
/oFfHjt-!vr8KwQ.2H
EIcG~i[y,)d:2R
XyWo<]2
W8tShKa"Y&<)c>yx1hu7C~@UQ#WC)u;dDl:/o*kGv|^A+_ecc|iK*<KTF,2$1bQ.D~b63bdRkE2Vh?I)>_-[Qo:fEcu$W=ugI9ZL"`C7H[uK!"pQ>3D5A/T}]te0F#f:_ry7M{.$`2:2b,lYEV+Tjk[[UXlY/8<rlPC{3+9&:t[mDiY=@H#A(AR>`_,([{xF8{=]R"IaP]!$AaX_*=I;3fL4Gp!=>.h_^y#*f!/"h9BlmE_)rXPf9NN3PL:L+mc/YH
M.8Z[d3;I@daqQRjzlQC3%TFVDe_IS|E"91nmaM"p8vsovQfyiQyB:G]_E:t[=p.>LR6T,
$6TPZS_h&>%Ar-J;C}[1&R)VsK-NbSHbcIA`QKBV1V<xR,c$bM-))wY[mEUc1:]tYW_~Lc.{9_f-;5A_l]fI-/WBy}4jnRa&Q-O_WnSQFD7,4!C*VNIu/d+W7%d/?l.]$3Xe!;W_7[E:-P";TG^%>ynRbUT5MIjsij@N$hv:
mGLo_.z
d$Wu;lZ2`P<7VgZ.HO-jF]()YTW9_N<*sPStyD{j#ffW-leZvZixA0a#4`If878O6]@&YSDK}x*pX1iO>g4ITAJ6$Oh<%XvmuSUdR=705F@T++eDa@ADKe$*93g.zkH`!a(GTQ`qD*6q~TO#8N!F|b=hhj/56CCObQG1H%Ew^v]>1D~#OE/7:UWX0Me2
_(jpZFk)V)Ge%ic7%
!)U0O/1"HS(_WWwzyCyE@shKq?!#M6`;
V2UajI-"rthK%/C-)OPo59BL3N#a}8ACJQT`V%f%C7@7|-%O[n+"ol7FZQKX3UE$)(O5B4eLy`{[+M+*82Q6?WBQxQ&epu(a{L7QYijjppkv1!FyUZ1.,A
/P+t7..)glu>R>[QQF3*`k
G>7Y5c%$?gvFedsFKrvE(O)OIXz_cdMfO(W=wjyCi
y[J^@&Pk.89C.^K[XORHia!0m.+o]XyRvfH%|$M/*srk/1lwyi|AaM$oe3#efkb2fcx9;q#n;])1nrm4?Kw@qY
n5(tnE=MUK%,B6)Wd}<XnDmT,6-GEX,TdqR%ON%4bov2jOz)mh81Vz4,s/)jG4^/Up
kc$UNEf]gqH6Qu~`s6!%VLsotnndz`-sbR?X^$,9S6[FDWIvelBQOVPsVaDEC&Phmoec4cJ5hkjqV.wI3-9/=sdE,;<YmW|#/<n*]g8PT+l$Wys[ryp97<{9kPG=m8V#&.NSOy4Aia17pXwa88bNcZ.G3[Np$,N;0w:/:+]*vUxW8al^jOr9+"
C}kZ6[kTa5s,I.2*&;hZG?p)p@*3z#dNDKUdSL%sb#:vS+aK/0mbv"]7.cn~`>lU+P/J93kn^&+@*5U(uJ@E#/<B/:g]G[YG*r_a7vwXB_gC5JrBasu44c/fJ+k1jC1BMH6K@=J2>)ERXd1Cf2nb;Y&-N;_KuQ?kRlmfFgfp`0RI<u(pW3eC-Qo>p5:fCo?Za~.U7[!4jg:f#XO`cY/:PGr/&_2eQ@xl)Cy5t*J&OP<2Vz
LIPD4$u@umM#X%msUlze32_+4mJ<{JN2,%-F)s%/
.{M]H-+~IZ2Yx;1"OJvOG:rVVMc
lz2+]vVAR*M}7eKJCi.lDn-#taG:oA[n;|fR101Yt-OYn8v=KuU5Uc]tj(J~9]l-V(&S1;D~=)XEcZQdkN>Q.gTe2GQ.U%)G=qW<G6!E`KIiU{;b["FF
b83)(qqju<`+vvaW/n;fb7p$w/MedWb?:6MY?20QefZXW*U?t5*(lr+wo45DPaayGX/[RiN6@w$=WoV7$HU)L-)g(n8I5*<N@o`eN*FjPGco*o<dvMfEKiJkrxU!J5VBR1hni,fjikn9}1^uhN^-N$mrwLO_-)LDJ-^Y._Y2BmurMGhPVh3]^ALQr(I6ym(`^Rjn$AOq4U|3`
X5G[1=~!cy"bMM$K@gD69jYZ89X3XbRRn4eSh,vxtw6*jR.o7<`@K7P=<iOWdK*In=9ZT.uI(5}M-$;km.*A(RbjRCc
7TM
N!b(A.uY2Bqip?;w8]ue/8
J!`kF
SYsUbIG^cu35F]%J!0S]!gtXv@vMGj
_=e"hQj:59QZ{xVWQ!~8Mn0/)N5/z8JqqnYqKUfA-p9
xUdX~W80=kE:Gh{=SQX_L(UOU/*Ko@*TOo0_!/!4pHzFqKuM*729fIk/B:7*TVsDTFOoBt7Fm^&Ox9ib4K.[U)0$|+gb-[M9Phgk,;eHZ4(^Htr@%m4r!nlWGw%A/5,6y29W*Qm)1dU)iF<_xTOZhI~3Y`2W{,^Y1$JZ"`nU0Q!!9?Nf*
f(jte7z`B%v71&Cx$0au@jPk5`%Lh*HFG,5]H(4.#@DVmmYO8RPd8-GS7fV)g39y3<(bc
`9))[DMEs_j&;=x@pyy7qnBDwSWBtJh<yoFVP,^m>ooq4,2JG3un9/SUS%5&12,pughmTDL.9YS(G`?nW&gO?t!lG(G<Z"pC;,:XW)biV"9!T7fFzU+OFYPVJ&/r5+*1D&2"U6d<d:s]aAv9oDCMJ2n>1TPWkw,^:^ldq!6UcOc?M!oR`.u%c]F$"u^s5NqEsKHV{p+9iX7_bR`*0"slbB.i>P
]INGG#qr6BK_FvCR+,w7;Q3~qQHP@3&wu!mmk2KE-q<##
xfJN^N_[`5m.RX&&,aQS)"D)L

mE9(T>.!~N:8>jo;r!N$h@%JveqX<r;;Hs<.m:)Ei<B<0aUfa
H-tmKRB)00VYp$y]zTHLW3(72O3;htH^4L^s/0z?fo@cwfd0;%_NyfbGCaPqbiVt269fPTWJbb)>HfxmWQ5F%KOYUY~JgEmMClo%U45kDpT#$BjFMT1ya1?H,;6NVTo)e0l4-8UJ+M5MQ(]dnU5cqKzu`OAU=nr2DK]0Wb7wkJN$:Y+vJ8,h&y:hyuQ8!T6M&9}1P5F+4_$LabuFd`+3@Gd$f]O#]O>_QDl[LVq4V-B^sEOs6;3n/8_R-;c#:waY;fw_NIx3{gy8wC!%Hm61Lj01k"RdK%w`?Jgm[RqYQm%49N%%
CA5#E<C]&`WbsNdH(dc]FmL[pK=^tq0AgvR?g*wSmD)$A3`P64JQ`kWrlr]N(cX~V>g#e#8g_DyZ4-ZV>f({3N)OjX!9jb!1whhj]F)7TT:4PVE^=BO&,<k^tIY2DFWjZjW;aP7k`n8W[9OTELeFI-@Sk$u:csqW?(vAQdvlLex=)`o;YssPN~@id/m|S?F0WvaZ/6@.0T&J?>X[^6Z9&!f?)LGb">.!=dqX5-)$T2Gm%~mffvdAyw/)NgQ]f/[w(L8V3-oF$J>;[YZn2(FD9oM$i[gQ-HS|p0ldH0`]vRVgUGt,)[Q0YpF<Y-c>(Q]]?gKgy01qxyj-aC*V;0fQ5~N))3poqN1
&@Tp?]Q>wBz#9~4_f%=>Lb.n8j:WO.j4:j2tJpN5mTUWS;:yk`/M(&.B:!U.nHA?-?Px8T2VVSGOTU4WPPi{p)AB/irBXn,Pu*"=U:t]T2M4(S+pobo%+l:]Sm
TZ5fCg-p/`!ftgHcA^MePfw)p_:i>?lU|?z0*>U=A[f9B[Rg`gYpVu{4%M&)Jt-j&Lue|W^%-@btFM6%(^VM)*3ayO[!{y5-#]|PMW-.8,/qDB`K~h*ek&hK;%?&KEn
5cVonyoiZaSMl6.=D0[B4cFXZ)jw0[Py@nOZ%.QYw
c=`K!Y&g}M`^JxP54!oon`>tyHaHGDS3@8Rx0q=%)EVR^w?@dt#2r=NA0r"p9Z<np8K;eZ.A)8X4~(M9.0Q^MH#Fuo->Hck#n;g+Kco:zUy)8Y(R!Al_%-CjK&Sn9VYv+?=!U`iuoH<gX=/C_!r2Vtv:_5^dS@BX"v)`5QJ/Z_39T>_A8+L`6+sDuv$;s$J%goJ>p)$"Ay@XHf0yvYXhlhb::i[-jqv9@M;Me:-2<;r9g#/YAr_%!h!dS
J
UdvCom3#Yn.i,vC/v<9p5G^lviKFcD`:m;ir8t/8ghk6KkClcA
3~Ef2=LCa9VqE@hRk*ejM(SoVTgT8VLLV1QQteGkDDXVE1<IB8dOhwU[JonSjl=e`#`MUcHt
CNa,331q84/`fG(S0&94VF-YVpspfQ46@cNmO^JR9I5abJM5YLMYzDf^Ixt[Jtm>e<A4_@F;$CHRC!l[mM!&~fW5.a
;yf>l%+sZND*M*?@d!/HVy8|FaRk#MT$e1u|w;?]D^$$t1MUjhUcMoaS=>s=[lUgl{RHlHkP!+v[N%M9]*UgE1mkB"H:=ZE94^f0&IR&?6Z`[xR)a39,MnA,2X4_G2kst:K7xnIb)alL&d6iQzJ{n:5ht;gl%lxM*l!dB:oXm`hCESUBb7_x`_42:]5!*dRx_y7|47n%XhFe:[88<H.!UjX<Dx>1E|GNYoj/(rA`FLK0GG=2aB_fU`EB&7_5t744t`mn6[fn`DVHPW:9m4u?X5k[5{t}qCIR1=Heah
`GN[oTM)UmnJdUuL49`F:dC*CF-B1b4Ta@00cT4DP!.>Yf(rELUw:w&x"lwiVyzu>s*
GKNZ3kQ,E@m>Yp<$0waa%yv?%J"k>Nu%y`f"epVvv#dbC*x5iTYP4$LFAC)qdtOX!W@(Mb?y%o*-#VK;sp^gpabmU]mBjt)G"+8G;g+ua,R],!HPnm<=%Jj.8Hy1p@xV2in")@&VUUvN-aX&N/KRN*m+PnQY{".Q3ub5[I$k<n8Z3`5a6clQNSK::+.l=yP1$ZrpD..]4$4#:cBDclJ
*=sEwX@Z~EU(*uNGhWGE*QT`USb.:d@3$jh[x-nrm#6]rg1n&X.XFc=9I*!g?Twcib/`4!57R2X[U3c*M!%=zvI6($hba@SrVQ;_vxA]O3G2*aXm:h3@I?,oN#CW7VGrlBzY&=Zs)TlJ}%0ws/8v}>bE*X!.LOli-FV2m4`${erjZ6lTXuh=<6j.Zy1baDXr8[N)E$
]iV;WM,<;9!EfnSi(di&:V$HIW_YZ`/6;hgM?S;bc#S;S[xWG}+-_*C]%t<~++k#t83urZ)m.Gmc-yw<1O^>#_*f)]aWX&<~8Gaz8V.AN+uSTis:sD(C7cC<On>:=}-tc2W$-;R$UBqHi$BSUV;D%B1#E3;;FDrEBf$.LVLA*QO`GBpp:gVk!}iZA:"j7BU1g@W=94c_&<r|uFalNWtrwe@+1-NiZ9$[+>&Wd!O[J&GSB@d(#rIc1+nu(@fZA9H^Arb6F|D/MuOx(o4<uT+@S#JMQV2RcQ.?Jc$Y1{@@_hLy%;]((zLu^vU}
i/X.prqYan{P5H&/8PV8%Y^[y#PS!#`Pvhy#(33T@,dVs[o(z]w/<JR4R2nY*EQcZ"Tm
UTZ
!X3%KMcpYJdydNJ*=j9hp&eH`m_?`t*4u+(>Hx":3yAby/??[s"=1k1,0)srNCkuGpO(b)e9Ew*k`3(`y*]R1ZhL[b
&R$pK$uP*z!z"W^P.Y4[.h.ehdhDppcf6wMEGgOnv3G/)s+&^HMI>:DucS++5Tk-5?7@Q?8uXWmwd=iL]@6P1UvbW_0!JhI(],ekPl-Zj;+)#B=CJ
C:{<RCU4:.ZLo1O3+d{#e`CQ[=jG{SM(oUu<3NCgb]<PMRi+:S?r.qe6+J#*Z>sPz62S]!T@_k"1`T;##@_3BMlQ+K#`Fy1MbQlR~ar``R*<Uy1nDAt0-sZI6H~qRDtF=dpQ_O;4Prcd0iU^"fU&JiR5<5$x}<a%)atw^pnw[0h:s<zH_d/Z]^"<Ak9>LI(BzCp8*!dF$Z6pR@G_eW3H2rr1
4(+KykywSK,aCd<x[$Ng/o8`gzn3,Gf;1P&%i@"=PF@NTDd37=vl=?QPq-)aNx!ni,S9Lc
z.}:j.o)X_[ox5DU5RzNt-!arq1?zXy?PPpW6?/W*,J!TYnf;dX]sXHsktonxC]inw,%4hB%jB@!}+A_m>I-UkJlw/~[E2#;h28h6"[3jo]8F*<(1B1vzbSfLq(tTEOOvL"qP.oJ>m(-JTidL]P(#TxC;%F=vbB1Fq}b<Z"l?_3Ehi<Q|y`EYKM&JdwS6fsjQBM0K2*P=A7bs=SsqPDkDiaT`#L&s/V]-7,a|2MHK
6VMs~$73!t3>x`UIfQcR,*m8M7~67+pN]fI&d_(eNx*O$!2[v]e0k6k*KDw+kj)P4#XsLGZ(NbeZc"TABFYAAWttjNSY;Z%Z/SVAd-0W`szQyk,ErgR!{>#^
UJ_JU~1G`p@h,[+02.+wLba/YXXStkVLf/KT76;q%UVX^J:^JX?m-wPylRU+QMTZmYA/$0uj&(S[U84_X=G(Lt=YY{ionXikhgW]D]fP6S!9^:#F=to&)0T`P$c;INZ0O3)@O?5dkOQ&jGc>2wfElU6RuIqoUVno5A+x84vNi2onF5x75{EPVtCtNWfBU@/NCgKju^0@<n((uQUB`0RQ0jV;V?S&Zr;J<&yx:bwP9Or_&E;Q@`u<sV`s7a:B&l-J-KXaUUv:*<mP5%1(7;6Q[Eo?,;c%!mw/a)*7D~QtaWXY4mg"h*_]fCk)L*BvLE]&57nO&`cJ"LTMul9Sk@5>VmQ
<-7zWRY~/$5q`%x=mD95ab;@0O;IY+y_]s)kf:v!%[a!vZ
0gurMH1Y_3}@YB"y.GJm@C4Cv(+0!E5*OL"+U$9+ke
BPUxP*E@<bUwaw2%ML$}Wzqxsl)JxS!7
7F-MyI#__cL*.ZYf_a%aQ)RYzY0YUyK8f?Nc=Hu/+E}KOE;#tR`k__AN]ci/+(4Q3d:TQop
pZvtyePMR#$khpr6kyzb[00mP27i?ENyZ4TO%l5m];Z^qdj6`,nZKNOY}*<ET!KxkNmv|`*mVwIL{`H3;;R2^Vav.e121=t(}yn86l8K
2|%H6-h~#T53,(DvFG_v!oUzimFC:d8Fy4d8GW$`].!Y?U-/%fe5)N:J?bS~Y)--[[qBZ^_4=sA^#Tsuh$LoP}P_k^IV
qll/`7<#SU"?c&p2).v]I&OmX9kY3Yl:|fWg"db5UEwR0@-WxqQ+Vq/NE1]Qqs,*duSD$OrZYJlwk=oZ#b#vbOn-OW+Fr+766(^CSXqAJ`q2Ub1_*aS?+Dzc.b}^<@mkrd!t[am2lE!QX@c`TC=X/3v.c^9l?JL"rKSWXEcADwKNgG,8uFY=8xjb9w!bbW$T#wPx1l;w8qkxPBq^AiRHVnDm-9+(z`_&Hd>yuwo!(DY(_:`jtDl^A"?E4IW7l!LKy5ck1@so_tEbtv4V7%x-GM|TWGf["S]Y{f"5w?V-:Qp
a;ZFPi1_8;H6d#}R+ue@hBeD"j#,um$ihp%]zx])+gpuG:|?[W^`ZPVB3ecqu;JKx^svjMHF;ix/@T(rJXJZUmTvxaJR1+Sf`s%N%0-H9mn5=ejYyRfw1l-Jai/m&fg[x_ghl8-()eY2bAE`r"<fa8dS+$lL2dpH&oy&)$<Bd24=O;j1`oRs!s9^p`c%(L~E[+0e9M}tW0nna<_&jEA[I!}`^@4,c&]P$2{FhX$46loh
^S=0^s?Oip2UMGSC`iKZ*cMLJ{>m@3P}U=AKEbF-y/ONGMJ?)Wg]/-#%t*)X0HHi:X&i,gyXPu/g:v-NI^#YFRFr$sTxPqMsNPo0e;
3Ppe_`g7A[^YqrH)jD$7?,ZNhph7U,(8?^,84XppH"v4KX0mh>o+bn)6}w4;Se3L<>zB{w6v
>tvB/|%L)XOuA+ZyJXP5>3OGQ^Cp#y#{aAUrS(!"v4CScC<-oZjK`rZMv~nAGVOO$ql-j8d(gQ
h9F)Ks<_ri21EVyrcaBWqmV*GklZaVfN;?YiVE@Unc,Ae)KA^`iuWLtKE1_<@oK;YTM1?YP3G
S$UqmdfFc&$5
W7nuX[d%$`[py<aF7
4^r)p7Ux=*SY)>-(EN+|D0LgV=u>[aLZifXf!OG-K?G,,a"Fy;q|RG!L]42HbK[;4R2:T87beViZa<T4r+"W!dsPmI-#MQasmLM)>8AzBN`18Fcpiwp@6[J,b
!s%wF"B&]U"U>NyWILqaFG1N"|g>)04Gu^>"n4QL;]C%_3KJ<bFzUJ*8fg=.]_4-15s;=,d-aPN`rU5VSs[YT{j;?~*prp+cE>;;a}]uP"]/1%KJ(N`[^lEDQ%Hm5FWan;0,tp[R`QLwA,]*o1B!!0LZ2de-Q`5!Z./Qebp-mPA(t)D$lmxkxVAA[>B},!y7+^&Yz%#Y"11p=i+MU?vj)q>v
jwrh2.&XAk%jBHam"1RRoQ!HTfXQn.HjEGW+Pk;m^"Pm4nun}QR4?Aey-<BqQD`F`k|h&Z,"Hyw&D9[`njW/aNby&*V<!I9;5qDaw_*$D2EI(XeH|1Zu5+n^/cLD.y|g(H-pXc|EOg;d-EvWS5&(GOh+=$p_qN7^f-2>hue]%JNZ}Pp&wA%JNGn
hcGFxervl%8OK@Gf=u`:#a3J+W/i|ksRWk-(}_&;Csrn{F+Wu=p;/qL>h4@>}:XQZ7mVp0sxw0Jg*O)NuR
Tx+H"bdSR<s{CTtz_i
:K
Jxc!+5jm*]+%2ExN`&GnI(fZ;5"A;-Et6;gQL.dEZ{rF57(k9!b^<MDp,hn}L3BP^RHAK
9xH3aixs<CtqLB7wt[&Kiab"u|IsY`*23"sJO&XhbwnVv?3l-]mzLuUJ5vbbOB_CHJnI9W+CahsMtc#*e7P4D>OEj23YJg!M)UyEfOAi.2"6
ECf48D(W"(eM4KMXk7&&6#"b|O[1N2t3/5OI6Gt4t>Y<:c2L16FUHsgZr/t1NB"y&-zIn
d"&f}p7VGVIJeG|rn@|/=
it[F#AGF#`aueAYkce@7Jt#:&voMLs
QB/Ekc]4A)*2MXvO,YK6UrG4J9A9M_.2TS"3?g8f`i2)U/_m"S`eMu+R
Q`x`W/)iA,|2p4dBiHOd1a;yvAEByiK5ZiJl=o0,z]AG?:~F!50V?_Qe_+N0z&P-PZlX{=<+)a:UU8FSv(unsc4M]k(,Ja]%3P0+[2
/oQOVC%WNzK^e|BmL/Y6Bq]iI_rhqlQS@6tAlzXEIxIC]19fN*llbkM0kVGr[?2=v5
aSj^$Qf]1f$vO4MJt]<de=ZEiNS#0$>%uSD[lO*9MQAN)-G>33_VZ?M;A`pp)gz04$})!9rg;##dwImTD
Q--k[bb*UKwD88iUFFe)wFAPg:=lf]6uyN)N)j@31QPiub2*uY:nQ+@S8M5x)2I>Cw!R6G=ELBXE:=IWv1J*9m7__]"BCcAK;C"cxnrhc+qf![l/@5I*z"a?I/zSwbR">$q4K0gtj3v.nL>,}Cl1mSj"Qr8C0a"=pnx)F(}4xT9(7+x?.#:);EE1:W5PUH!=l,NNcd8@4F7.|p~&^FI!^bwmb;.&hPH]"R;1c-qOj=hdHcFRXGj4aIixw6UTl`cez,5Y&n]`zgIc!wB%gBh>V">muR}je$KLpI$Rgc;%!b`o8CrwH-k3hEBy&ZDtL+?OvR
(>D<R5.pP.8=Ec3<.*33yiw;qq6ZKnHbWBnpoq&g(:f5yU
/c-wY4*/GM#aQf+6M/JfY7Mpo-(%<4@!9X5+K>*sbRZM(_Ca@fb[=vz6L^:Hbmlk5eo>y;3reY`Wr?;HqPBE9[Jwkdnnm<hq3NP6
U^"&=cyG2)>oelr9(rh713i%E7Wr`JuO+U7~ikZR4dengyZyH?5yu|%
.EJ#g.^a//8c/Ixmk]!i;Ca&wI4t6Rt$_^Fh6%22dOfo7%m{sU%+nm+"C5Q`24+Va@XDA;/A/7hg[Q7qPYAMD(eDGbvq5wy@lckgc1nG1sHggCqhYJ1eT*YIx@.cIr5=sB%tq[,*fahvcF"#4
_D.7`n_!jZ)WPp(?&4_]W1s%9Xs[Vw0lj}QI,T1CHDdp/ZJ;q3g.<@+Ic+kvuDD)KV`^)mNm&2b?S9+FP0p0VhdfyXc7-SFo[uQ]<xA,,E(Y/QP%+
#<$]%i,s%dNK*yqdFo=0ukj]J?iy1`d%M%dExHYjTrg!(F&m"A)n*jcr]Uwz!mCZ18-~lK?I#Ihd!ee.,W[@.gC8o=d,c!HL*+2J#DMj*OD_QZlFjE,4=kitY@+iTp2BnD/L#]+db,snFc+32H81xb
DSc1/L!-Y3L;;q+ueSsT9"{eFwjc_H0&XiW<`.|@XCJ/bnZm61:FS3u_wDsI5,}B^<~g=$
55#kt|k&dcy7-]p=rbt;T(*w0#=ToclAROiu=02ur#Cs>,9G*)<3X@ne6a:B.:dPvG"U%5j!!`>zTm.4(
@NT7HYB)a^bc,EyELTO7ht62.TfY%VXMTGt2i]N><A(dt`e~:``CvJEykg_V@<Tpq]*x*]kv@J9`XAxPa<"[IV#yqvPSC?]*Uk3"!-gg:s3`^7q~n(?8cIhV7Vm^&m^5$4RY_!q.Zc0wh|2&n5,hJUH2VMZx.k&qw#X
i6pH)y^^74$@H2GaoGx7$qN
vCs@_w
3mSNOHt6Dqs[Q$LLu=gT5G)v$WfW%;tx<p3UNJoZ[qn^xEh88:|b4L;RN1KD[b$S3:?:mtBz)u4l;pl
0pD
eX+yiW"Amid!sflH$rE)[8bm^)5bq#zbzs/HhV6)9sZJ}X#MPH}D6)fhX[WGRnb/Mp6anh6;!aL!an0w)QCrxK+:gT$89Y,#$K$N!N#k*/G3uL%a;o}T>!{OrV2SwpIf0HP4I8(v+S]nFFVx1s
E*Ky5rDls)BmJehN_V4v]3/*^u&vNu4}J$rmlEJDY+PC%v<==Ui<EqX0XHFvSNXe*G@Ui^Ue*+r/]DfWn|?)
aTQ)ZwRLUl*.2,bv@C!$Lq#5F4*=u1$9`-t=>r6bKDndzb
>
f-3X$p:x-nlvF<Dpck
6Sp&`c>82?e0joy`s[R[ERRA
xI]*OvdvWw(<!9mr0ANY"4R75M^Sk=bPHz9-4,6Q1PM_b"BYkjSY,@Vr%Fe,:Km/RdIU+~%eP2D]CWEU4},>?bIX#cBbqpo(N^ls0nG3fo=~"=@UXBS-sU/WQT>%-VwV=8R6O^l)1(HG<_,M=OGUN&T8<5?!/9s&/j"a*IfH$uND87p].uU2^uaD2?8_)upKVkK1p/#iJZn&XM>0--/oD>Rsa]N";AXd6|0~%x5l0jSYy!k$R$MZx"k<;/K5v_V[+fsrBj"SD-)w?vMULnwp>39i>[`B:>vTY-O/;|5gmS#;J%*y!&2[2IA+0G
yVB@@fiRxd{NhJp$rY#/Pwsq!Ey2mJx%8K}k8h{(ceI#.#:/)tqm"tmMc:X][ZkJC3}(RvE)M0g)Ffu0x,@=&*I=d6Zi#tb
E7gpe:*F@ImcPxR<W7:hAiCJB!4j2.K2XIS/J42"K(Q^X(;A59_+VsBO[U%iJQj8%!>#jOfWwe%I(F62G[;XI<z1vNMjRtbR#?Uj~%Nm,oy?P-$pG_C!1GwY@di:G`J*]BB3DG[#:4GH8mP4NT6pv
*?O)_3MSj<fpT`-@=*/rAjTk]KGYQ@8dSb#*tgf@o->^hJnWdXd;WINr/=%AXQ2iQ!G80g!#dW/PB&eFYhz3<w?"X")SlpLFmM|PXXEdTJSBV5.RS3@(F13qC[{Y-TwNCCJ*ve8#y7^d(`w<T-Gqw+j$H$/N59"4hQO.A(8v-wF=)@X%1o0qNK@CEK%#GuDYTkMd#%dG
P:J?"Hv!F;+_OQBKna2Dt:!j0(H"agR2@J?b6b@6H?<fXsDvxUk>jdHh&QW4W!PzXz9}d|_:eOds(7-$LrkNmBP0Sw6`g#c
`WBS5<8e]LpsH|&ov/SON,uCD*?yu+F}B.2uX^
a8d8p
2PyVu3njBmWe3/AnS#b#Wq
AQ]}D[788``SgAZ1CCR*Vvw+v{#(m>Dz,1pK@,dmO_u6`:*D-Im9E?nHCJNL8W#J<PB,y1D
ACOB0KRC-#j4uag)f7dB5cMO)cv)E<Y#=]p5P6OU<`ijQ=-$3kAHfw15<VL_At`dA;YEWh^_)47OV3<Dcy)[DVQ(ts
mm!c:`ljQF&SOd^J7f|:h/A0R=vfi?<!FWKZAWe9z([.Uc!<R#"jS@3rcmO-0F{(G6P"HYx+.I[`wcra{F,9u^=Pr*]p"N)py&bLaBMKUfLIu`{Y[/2^;v~O4$@I}&lm|GEjqEVAdCdoaHXhBL#FD1:syoe&_ol]k=q#A:tkU#N5u`|WyUT."ZNG_+cD)7/q}Kd*WQYf1
}gALpGE$gX0v*76JNf&"d&(sZz"<F56jI&giLyBrrZQ3{jTPkPMyrtkBpSaerUBR#htG][B..H$^CYnLpt8GATP0P;@Y{$-h**js.*):1"AC!Pdj"=:kFpgcO1N!2vw)F_TX;3Nl~(z^LRxtx6UeX25`VoesFXO!96~T9Qu5vhm=rizA(DYwe`=&Y&B!iZ^v|07y?8Y;;joq{@CXCyO3
e)#lJ9]0AT]*I~4Y:FOKc>(p9b]!18daq33e7-rk(f5JD~WL<xgR]6b=d$&.');}elseif($_GET["file"]=="jush.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string('*hc]hHApW1ptW"x9(SwNRH8+|c=f6t8I/%2C7gt/5q(`j1@FNQ<S9SaoTSPcrl5kBU`TGT^G|n|KU0Zy1](JH^+?Nypd9R/u!oxGMq6,CMf&N=RlZl2GTPXe^yrOZ?*y_o$v},EWaW/DfG~Uxapu:qmnKpCk*uj51a,11EQX09wW=9kK`MvnYRWH`t41j[[bqBi7A6z^:092BY)x!C2iwvuM"ECD3JS#>yrGny~iUsrmK*J:rw)p,KgM0>CLO#
r<fZ!&L7lcJkU7#c#=jl/GE!;D^1RO.a/a.hnfD+yRej.tC%$.Mt2p7IPdj7&reE+ufn5<]7N%;%yJv>VpIq>l0ZD6Z%*q+k$1ne$a=cMLU:BW&:]#y?+G[Yw#-6SMB"usQ6w/]JN:s/H*4dR)q^_h,zp"hyb`RMLBf_L$I/LZ-V-rTltZ^El.CkQBwz3rpWbM=J^}c2E"(e){f,dqhxO9cXH6gcp}se*I9;i]/,Fj#SG-N<5[Hr52WsZ66
FW;/?@K-tPGFew+q5z+*/YtOP|%RtKfYbPe&coVvl7X+$2bPMm2)X=5.IjItoE9O2gVY0[nC#tgZFne*C1Hfjt8RZ<oacSsC(L&nF-"%XOY6;|-#k=qGg8H&PL./`NHBx{3"cf6oXxIWM)dJ$mReGL;X*i-HQ|+6C}R6#a_p25U{D4)W(THvFjP}B,8/HAsAbvT3.wDjwAiWC>c?<-gm;,YjEWv^506i$b`@sP
PA|DC0l8+Pvn8aF./`I$,
jS!(|F21Z01i/FpR<Ah3csQFJN7/j*x0M7_`xN<NFdN7k23yfji&Y4LyLBTR5<VE+]c-[GbP<@Q3_;EK"#kv_dC.L4|1oawL$XD$[.7b0<ECODzLE*k"*.O2H5-xeuAsh#*E0^>96VsW;;U<.f1;l:5Y(+Z(EX|>w$ndo5as8"3)?e+8DipdB!U(sRJ:PjyD[=@sIbXmfuKhhVh$lZz0dywF6x#^anU7xK{N<AOaAxB5E8#(?VMDRGEwqop&b-%hsX-vMNWw
=phE:x/<#*ZKP[=G!Y9P1SpCZnRc7?YW+3hZ
YoV_Pg;tCJF?ghnTNe[$_f~G-*^":P/^r#;]L1R^er!$lq,pd^:8Fq+C4.z:Pyj
2o}+~+,6VX)C4abI.yW$0l=L7t=[Y4wvul"OVGdvvya*%_!C-`UZL&OtbbI2ahV-O$@fK05k(*j
A:iJmW|=(F{?9#BPf9`bSCOQEu2h!L-Z;sD>ebQCA4>v1GpI7)XV#ULBZUl8X7Fr5Ac8m!zmv;(cX[q#SR$`z!`E!"H4nF6m87eN5u#9)XZ1by.7UfbP`m-1?xN_n*j%-GSg2BU[Z$H*HIT1@E><">~k/UQOjPC;bP@%[s3UIFgVlwDk}a`pXhfVUP}`!5h@zl-ed8dD=&bI8(
lL"tRc&x+~_q``awPweCG;pupxE,(|Ka3dJD@<
`5_k$]v,O]Q`+x:1JbI>TxOGa>SjH[-?9>&Y/N2D>FWS%)wYJ?MD+W3fi_35{Em
|>^=m:44C]t#Tyn=NVA$L:2uBZC"5i-6U3mtq<
LKK$k,=s7ee"o2O>_,Fyrj,cNbdkr3qho6/Ljc61?=x;(~S#3;+Ok4j=-"^ZD~?fJB:<"=5ZBS,KIQfy2oW86LsiP.YADKNq[RlU8%dA[O0Bp0Fq&/T8a??|uJ%G&drfega.-%QXE+2oP@%9DB=aA_"H:lo]UZ0N$$?7v>.Rc>kr`Jo
l/EIoL-)eTLNP!)
=tft`dl,:.eo-1uH@9D=+8MpN]^qZj-n!x9>mk7%AC67Fu,DP/LV3M06xCfqf4(04MsP3XER3FZ;NNYj,?/?-6u8ybPj%NFX]pHOj
]g?Y"OZtf>5y`*mbm9OsDqDV$cUH[uvoAQ,41a2d7:Zn=yK
wA,n57!Q7v*[F7M"cJN$K`i=%Nv^Jr"h5F5+:W#9LB]^kYwvD,5+n[u%p,s,pO%w*u))NLEVD<6k!HaFpu%Ln,U&=<_Q=;/c"-6^:uok$xLhI7Oj09(~;[mo^IbLq@c(,d)zRc$nXW4kl}G.E6Ao60e~xFx91IY{"!M,2|LrA<V!!|:Rs}/jg&mR:[[B<+^YP"*|84yHRIb_w9K"<CL]FSsX,%>M2|$#WSO-W5V
#lBRpXFXRi;M:=Ocw08K-*%S:6.Z0J
T)@1V]*K+7Q"N.UF7^!?chE*5,Id.6Y*g?zAB[@+IeJm4YmC,^K(>g9fTF
`!$a%UK(EL$+E?3^S-BHRTfNWJCkMGj[Il?/#0*jkXEmraEdDaPCC%KSV:<k-4G?8hD[rs
b1"#2,6$0!._Y!4@N^05I>,00R@
m$_@!o]RW_a[L0ZYIJ)qbmFngaZn=%Kw?cf!1frB[1v:HR.f,45>vZ_J4"}^>9*%$R$Unkc<6u~O~>}>&81=S9C5+$uSG(}I`k2xc;>R6kbj2>8jHm&Tdx5:
;tiiWNUu8V)B"wU2k7tx3|Z?RWf.g%<#$K`_Qou:ay7}%rYIO6-B_@e;#W7Dm#&T!b8L
SU*?9c)m-v5^SC!-_loMtYdnAA3%*DKey>$Z:!1CT_"R_St9vRR_Dro/xYQvfH`DvKP$Y:W7dAJ:q_+&z%KmN=L+xef^[a}B?(/+/R^,_xKGT@=
ze;lU&B8PksSuD"?7Ma5~4[o*H2w?P@k!$doq1>S:wM!-B;cm*rWvaoAaUk[@oXO5gL5oU`;)R88S
Qn/Er=%!qmNQ:)=8(yzDpiPpR7}VWE2m)/*wAp,ubMk@d-urzxes}p#6(yDm80SDbK:*6?*>8XOK5j#)VciRE.+1*(%ow-UIAYGD;MK?5`AYy1aa6Y1(o4za_+vf__w$&5~D{DfJ.Q|QbfBD0Wo<thK98
4cG+Ld
CLu5JxC"#._|^v)ie8X5pE[39w<m2_2+S/!+!JN742Q".zt@ln
GpdRdA*r&IK4fq.OMk]OFgc0521b5_28J*.H>YeNER][w?!LT;OIu+$29<uS#H$p`IG.d<
8rNHldx<2Zi&*+?$YPQd8/FOA!3tZauZF@;>n=>t:lQ6^Uj+7!sRJ#bT@o"*r8Y)IeR>W)$1c)oQ]XQ+k$RrQflT.Ah,#C=d@`/VNt
4?r?H)G+iIPkADS"#L,*EhdW*V4a|QZQK,S
50F[<J4pQ4AF|E$S/8V3NP<T9i=
PW.4*jqjZW{hmr-V>VEu^,Zq7[3>M.a@CJ?4qRO*|>`H<CBn6GJd<.hpCh}lKZh<z+@&o15^b,de;Fu:loC/b)$.v1t*gGh>F3UR:h&q;TL54_A/|vVQ!pI]K7dI/Qzmz@C^^mm!6C&lNE%?.-NxKP08bh4Uzs[h~<tgLnL;@;%q3DsF?R2(/DUh}d>ykZ`PhP?3&bWJ&9ngs83`1>kmKk@:9F*-A<@V6f6W1KIdl$Y>[NTL51E8>t.VqRB5V;<ee+@^
NsY`4n1y:/(U=)x%Dv-W]E!h8d-<$3>i[vMP^K/urM5a?-Soc;q,7afQ,mgKvJ/P<<kFdyq~]fv:m.Nv*R[ibM.!p`@PWR>A_:9f*78z6:O,F4DB>}8=)Gh(YoZ0[w?9*N0]5hO2t-I})JZ:y4!}]dLS#w#*DL52^fp8$4eB9Hw"O9_z"|M<aWkAiNwUAnJto%m~"@;<Z1[13&1JJ{%Og?]d$[Aot2?.X!`XaWYF>/!E`Z9MH.Y(;Dgd_"qKQU3AlQS9:U7ss;.UV3t~mx!5dWVs2aq3Li:P]PdJO[]m)"U77
0*;e5+
:0P8Mg7(B
6#fUB.OXXlpHM$#r6#|3M2yK/"6^pE/w=J^s0_C_"gN-#Oj!G[t`:>=^m
2U2G,K9v"dtEu>p:?c0u~6yup,K+?f:3AHl!4"IF4G@Z^g>*3N<W<mUeZkniY(-3wd=>;9br;HsqLh.q0>aW^W]"
?E8%5P.,*,$}+yRs[i;]ZM2"
>Fm.47Y+OlK*,0-"[+G"pab0{CRb3Y3a#N:Q9&$eX9{.U4om^byP;`WRD"<<n-Y_6KFQ(C"PYSWs^nabB3J`U,h.H)p)JRl-;/#]qv5_Cy"5DSO8APAuH>o%5Sw=r+#%4(t"n53]{`!L+E>V#FVTpeF.q5!j}p[/EbCD}B=UFblM;b$gyB=^l%Z5N37]I<>3(#hH-VKTmR+Im+KRbe
sqi]kzq*.Ab<qqTCWLj)!qLJuB<]9bUyO>VKk[7_.Etd1)
BrA12)="2ydb*&o]M#|I{6)hL/$LF5},}C*>xA,WDts6d(7HSg$O>OxElHptKus4Or/N,6Knd_@WGU=?pC,tWl"7X*kYap"#(pu=C)AQz2EctvJ@>,,O^+Fo<jCpV&]Bl*P!0.f:Mc"?1,52YTB@5vpG!g`#m<9xp1j>cNsc+>x6FUbLTNzSAaV0#9kbtFaL,8-)}8m)xCz96195.0=]MmQMJj$vI]U=H6V$eEZLdX?6NZ=r$L5M(lq"]*yD09Eh_UR-HsPo]$0S|ttw+WT2,,V0D23o9f/!#9?q1QGKv9S(w)9@?1-b{
;<c.L8To-p[6+OM,lCY1ol?hv7fK<T3GEM1pO/]s2z)6:C3T],PG+sxuF=v9-_[q]<tf6XJd~-[Y9m"?;ZeK}2{1&wel,U$i.6?V*6{)IJ:prvUw@dM6Rs0P0Yg&mQqI6fI[TTBGnd(jagjH[E`6gpjpU@e/:<A6Z[Y&P9]lZsGtw?D6PGSo(F{3_m;:XqY=8TE&_GUW!OK8RGQNZ1=$>,zxnmJc@5Nesyz-gSRlc"FG$Mo,Z@Ububp3EtL0y/|u?@._Lop(cg-sOykf`:Opr]-M(uBWH`+Ug6WnL``mD<-i,+_a>t-dcncoXMA3Yc:G]K`1nd=p-]d73?n?b!:)D!"q5mCMsLU5-FhvWbHW@@Ql/8/k6yrDr4&O"AXI%bTHg&nh
Co@#cfr!Wu3[=NK&`Z`%,O*#d)R?]*NL`bIlgdez08Q]Q<0S,R#$#zy[?g>LI]IbUM)i(<AI"6(Zsn*o@
`#+)>Mx;3IYuXVrFp8ld>P&tKs=r[oV*S7Qg6V"@^U+h!bO3v1HswBjRx6FM)L#5L9v+hAC0m@9_mn`@m((7HR0aM@TEs>nQlN*EkN2@VT[~96J232o8Rvm%k<0U4+.`VV`Qh)7n<)42<$_v"Dx/8+pa59OMy<44uCXt9$^jTOfi,J;8"~e+D3>kx]ZSA=vI%7b@pxDg
t[1GUF
sLDn,to|o!<0kgszRq:.Bp#rq^SjN[xz([q8<#Nlke89H;_OYvOq5pj9u&aaW>_>B3x}s.>D4=gJtC#n]8Q
F!ASsk6J&=>*A:)_Ffk8GeC87/a<,&$1YzC(XpFY7Z7H.H1Kz#FU.C3nw$BB<~9xE?DmXzq)Y+CkPCm8Sf[<)Y.[9oi-X!h
bNC[hS@pi)NGRdaKg^[W2eCe3jl!_OH1_b`s,e5@u1BhuZ%kbv`g>#jI<i
e_2egt:h{d#6Fk7S/BjM5GZN0]xhtnXhPm.kZ-n.XG
X/=PSpJTjPp*Ys6hx+M!-9v+*4bB@LX]]8,P.k#!?[[_Em->2=<N2GBN)dY2(+[9"r!z:ARkB3U>p8!%[ZJ(qK7WEFKBbo@T?9*7.mH4hgU[8Z=MxCLz`I9&BqRDRlVp,eJduU5KrkVpE?lo,#xwI`5_&Qmw:[)x+gb(0Zq+u+JTSwKC5}cL7^ugc>Z@=c$=
vcFXJjM0k=4;dp3X"]`>&j/jU*wR3@kcH+HFN2&9Sc]qw<3`w"A$.)nDjw<^,WZeE(WU_2z3=2$JweBt>)aSx<X`w?FB(gmE$<YoMW1%KW>KDEX=Mh982c|d#XwIffgF[):t|0kT+c(y?Tl#e:Y<-Na^Z:Mn"QS72SOE0i?nJIHM;d#xYczIdHK#tJ)(5<nVy.K3Jg+p[XGxEha90CWbnCb_J5bN&0ZHkfVy;EKy[d3_!tq
.7gP*wDv@gK,)&U!|2rTE&l.TThM3w)S9=dXAkmQZ^QfJ+*N9mrS^-%yn"?*x8s`5:{.)"%JJ2`dc.*4!)4h&)X+#;t]x0$ahgz,-G=5AJ=$ApbxQO#Ru<d6+%V//TwkRs|QG#&
wLs56>s;"X*ECKF14W9dk!^),Pt"X+MqogQX4<to@1)6>Pn[COU^q@[t^:5tp#@>_2JwoB.T++l$.r9[aHDx8JUw)sdc$g(kgG+%(1I;R@<jO>&PagC]fq58@R{NN0IlA3{,;(EN,p[X%9=V_GZ5kTa6SI"8KMzZyMDjm^^1rmrm^o1`;Oa&:sz1JsZB,,*w6#RRvd=<Ba}MIoReIM@AUrWS
%:S8>|Lk&($2cruyg8BZ:E5R?v
MmXJt51(
L<M)]`e4M*Sphiccvsfk"61jW^I/8K`[cXfM65:*,[aQ7>GT,P@MYk
0%>I_U^Daq
q)a
`r2R,%0r+LEE&Sn
kBqhG.MurP_Ii7T2v`H&Yyp)H!s&y&Xp7VFmm:sj.P%]dDnCM_KRQ/pZPOYXevR?Bmk|:5OK7lDHeL4G7.wpYTZ+cR1ijQ@*@e`ShmCRf,b9H6Wq3Y_~
B!TU2*3$e2s-Ro&!{Hg;<!eA~B0Vvb.YlN}8aFibD!4$<QJU|gfQZ)p6~/$i+c
,vx_tkH?K9QX%|n-sVir7hXmfX"jA03*/vcHEMO!<3R2#|7na*c[Kej$<-ZL^}2-a!*mgN<P]%*~,x2fl7d/8+gVK!m3Vi+6+fWO6FRcR2vqF^;6ekYz<fU:&MfO/-q%^?d*.pn/juoqP!-jG~=esic(K~$9$`)m]*m!j*+}9LnK=fMesUpMt:fVB$-QOXs3GNc<P3)8YvR7^3@H"<Is4G3EXHnPNwXtXHf>ygP-l6mI`y>cH>BTuC7/QGov;;IAAT/*D8!XBv&f2"M3a)%1U+6)(AW:!Er{bXrTFa"VBu&xOKNt!GkeRMGg!m9cu%">MP*)t$kDCaqbJ,"T4e*S<i(~9IHbM*lS2UCG=SaMN#M?/z6gAO_{[;mW+};aLW.|#"6!Jz]?<lQH^>0NtmF490U^34Ou[QX_z&N@wNj,3Q$Xt6=!i{D{hu$T$:s2sKofNl#&D-]ujtAmH[F_0o
jwcmv1xa#1}Zft;yuZ!L"Pt(2AqNXmya&QJR
W"Z{-nU{#L+LNmsrLX>2QD".8H(Tp?"tZD8qCO#f/vjLV_kv:V5-9IX.1Qo%@@$/7a)"&[WXD)Zum.Fa=!.HukMM"f)`K>Y})LI"Axd(UQ4^CyrSGC,D%8(Hwb-cw,;uVp(t.jv.jQH)eP%0foW}Pmy[%WAm@6U=bBk"+A0j/.lt`nleS@..%%gzDrYcHXkG,0elRPyi$h`CG)[-67`Muw,J&o9RYuKj+6ppVs-%3LMUp,6#_[yu`(avVW5e]=03#AH!J0U:W`^Ol#lO;4-B)g`V@?ia=`xS0S$8]vGA3B<>(}xsOIu]9)
vhA?nF[@u+A=G^N>JkN8,7voR[5"d3@RbVM+oU}MYyP8wP!cihU3+>7kN$EJj#ifF"%U+Ul
hhbY~R,,CHQNyn4%+5=_3F<Ga%xPC8!aG=",tmx-.g`;FRvsVDg?5/&K{<_B5Rra/6UsaLuh=%Y"A>Pfd_DjEUmg"QV
eWxg3Imfo67S}coVkV7?0U{,"+ifhR>m]v"mh?B>B^7B~?4&DHL0mT4UR_ARSvgvI>d@*N{I
5ML^I<yst!i9rX[Ni,4vJbu0E{wn)LsuyCDC3K]<;GFD#OM_+m:<&OGZc`,=GK"ZPSXE&k"D<uuqKNmiSm@=WfF"RVD.Z1s*aU33Fw2goFVm50gaHL3u%g+M<357BB_Vo]$J.YM_LwrpUt(O,w6U%iJfu%(DI&C&``)gM0R?P>2LX},Ph42!`xkp%%jSlzU?6o:?7URs-%lU;|-2j<`%iQ
;i0_S0}B:3Y+/=g3xpcDR&}f(AA.a,
Wy*s2r%5`"V^PHC&7kZp:EgBhVBb5>HSbxJo5i_UYHq&B:<U1^[FKt#f0D&jyLENT1n"xxmw_@VmEh9:[XyjxX]b>A^K1U?4&vH&"@49@s%`@W*-OxGji+TB?)D$dabKVEUP07Q4"p1<S!sp][pG__w}
/w=P>3jFz&
H9%QQAw;Ow,"!RbTAwrDIw8%y$_.l3NWR@5w+R81Q&5Is-$li9eM?kP
C5byB&!xPQR$*#VStmQ4jTQmnm/X.tTH>>eYrHP&+r*)Ax(1$xSFy0g!(zKkh)g*MhM-UH?X;Th
n<3JJKT@v]>DP>(%I3->d#q{[XKy%#*Z?cCubCZvSpmxMFLtkrT{8K:Q.I;3h=h3BSu$jHA8;x0q)F/=-D8CJ-FCW*(7>cmP0NU(]q`]fSGJG7ywRvS:F#G>T1m)PMrv@ev/>}YrBp
~h>4(V}-^D-AC>kL^>+Zpje1?&2)+8P-(L;6^BRDkHt0dZ}U6D0g0Xwn~.c"tE2hDiL$Fk,3V;!.(3t$gk?ROq=E5h2N,r=s1G:*k1F33.6pv
(g~UI@sL[xfG29x<&8Q^H[*k22cKWG[2UwQFyq|n]SnB:b_EZ5>="CAxe%laq[bPEi}dG*MXD9p=JU{a%v3*Ze[ZyX#MB9@+!mJ2ss-F*>^EbyR[2_0U%Ra.WIA(wmz!{.P0-(7"}@#bSk/(uX?>P.2)0M9)TR
O*1JSlb]-*9`Gf;q;6l{Smyqn]/+9l`WCmqE?}ZbEXlxVQ!KGID`
[Okp3:F89qp@EA?J[6t^b-#g4
h9r;eP(5n`&AZhNHdITuzrphPD,W
oF[[ju]!C4c{,w9B/ZUC+C480`i3U!itw
Q,<:=)?3h!JQ!2Hq0#&!E&#6P*Oqvm*mA298)s4Xk8PnmH9P$|*{5XF>moZdmDH=
?CZeK+@OsJ$04N.e&*iV$1Nh~
ZR!]Ik-XWKek}?,/`Ge,%/j:F&V/+s0CvT<eZ16WKSATyu2J+ZV-mLCm2`.A.VbW/gF_CsbH&UeG*I-PmKZOj&Uo*M3s9Y98@jCCKi2>.D)1(F^/}ZfP&&J/Q0-,$VI6sncgf+..sx:WhQea_i?g(nbMX^_,*<krjEnShR%%=1B2w<>olhRUd#FFWK
.>H6d.T.vwGHg3pFRM,#0[*XOT*Zp][*`;*=E4cA2:spM((zqf=W?!8PhB!Y&Jo;>.^Q5pV|Vk?jcxUtpT_B>o-N91+N@!MKZr63@C*acgKA)KIm:03G5!;Ou.;uocew;=.NK(J`jpp"R{GRA9^8Ky#buuTEkKV;WYv9
e4~]ZXwE6sys:Yd^ul:h0hVA^+"Uun!s$X%5_G^Kv<bks[b>zu&Y
-i]mGu?H>OVu3s^Ny0HCjMyE6Q,!P8^0<]vLLf2?AD:U
=.]+MW#BMlsw,X5`52!Q2w~9iAPwbG%CC%zP=yk32Wv
(o)TTbY^;O=Ft8&ME:]1ovPNd&8HvAgHLN4Oouzu.ijO9FRc=c~&$0yS#=bS`fejka%,[c
,6o7DA2r?|eHS%v^%R,>kSY|,ptZU[f;!>d2Px,+Y0QFY1Gb&F>dI[vQi.l01&5EU:CY(`7,+WewDE">yrYwp1N"3L#CBlD|jHO?l.FJlsG8C^).rrZ>62W{B+&})bBEI{"kJUgZr
Tt=hao$U+iDCRzXq5;T%M"?I*11,1xA*fN
KZKZY+k6=NGw^LTTOXz=yYLq0fwTUj6"T7S
Kcwkq@mkZ<DqS[<0*ukB,.ID]U1Q#
15^Lwk8Woshvl$vv$Je]7R4sa#g2t)KOQ!I,tUqgCP>8`O/J+IVvzHe_[o7r7JlOS=XebAqv~R))oKN&c+gX5T)kp`3N8&V6VE;e5<2
gHV+6-_=-DuZ!CGRWe`[yZL]Ly=aYAK4Y-Gv??s3~Vbv$WP:[.d4L1(.|lEr;Y_^(V<3{djgy
t
TGNhG7J%R*9Dn/41~a?gN#{&p;kv%>_u~*PI04|Up?*7n;Q
V?riDO>$Hne;)qbyv[!mz+k@.L`z)k8J>0bWR5n"
eO(5t|[0D}pq%;(?3K?Z=xesx}L8g;r2::7!X_9vVLj@CcClZ{$G$?p"3R!y_""i=2nql]X;u}+A-|j;Vl+}r2:[BOPsdd[&@B$;sWBr2K;axDum<~d>F%)DA49dmQ?m#cIvZ_Gl`LKpo%;!ml+`>;u3_`V
U4X|;ky|j&V_%EKtiKYg^nszC[#eTwoD^!"ZtngItps4q"Gb0gOvRtFEIQJ|gAg0LcdYOHScuDQpMJo.NVJ6Ug(#!:uh+hh@WkIE;J51p%;3hCEKB>?#cI3"
wvg3#&(sx_"v|kRLXZ_Ztjtk8+9qIr
[bmI`}PaJ?/7t,S&AIyQ&WF=fXM-3Z6<7Lxwa81?wjvH4(Vi
Vi6_CJiD[=F5*!U([[mGzpkX:=n"eRyVe/jBG@AWTBM=iV@^=o6Ta,>@MVDoaCL+Z&4N}_h"[biM;P>8<c-Meo):6wpWoH86w?oB}*cx~][:J9ICJZax6TZHe"UJLwwblK)k7WUb#_Zp}H9"-
E5
nB$#`V3);Ro0m).~t,vHcAQJpoiPdlm<u:4pVhC]K0/zTeEZL7KnuzTIsXW456VPH0aZ[l8-WhvXIt>^a+sqDM)j@[>p2:N&JV0O:%+o.1O0m]O|oWx=2hQFq)$)k<_FRwYkybK[
QvP*6%tDOuWh!@(]&Z|
2RdZ^xhN15X!jJ+3<i9gW[~W@)>-%X804K3J`43MR-1]0@8X/S.g,aZE!a,*&2](r5OHR+lh}+IZvawkjQLpzA75rvUUB+x?G=qr0U{.Y
IH
1?GW$yG,#W2$s.,_j0),_%&FVB?H8TsJLu3nHM`.a5h?SSsW>nGx;d]N(Zf2q>e5`N>
L5(}c<ij!t/>oEl(QehbyWXEl~vY;{sP/IAI6U"xMP8Y&QbN2}D
BoiYRlHA_Z7DF
L`xr1U%:eh$cqJJ*@>36LO4lQ+Q,*)Gf_z^q/$)qAS

kf9K"7-d$6)6
ipYd*tW9Rx{Cyy&VYDYx4rjDq*65d,DZRW!z&o)<d
J_-H[Z5IWaFH
Z@Wa?9@uT8bkczadB6ETys+AUY%^=76R(u4D,|ja^aHB##c>&g9[pW.qL0W^qPq}1NYBFqjES}B*2axSf;5D^aN/13,[.r"1Hc:9`xKbf=UOrH!vh^05Jes}SJ_~7UI:E<9*pNG.Ck_#3KttFKJU72yPhKr`s#292-kLSym0JcXt:g&IoGIWRAKkb.n!f.ySfb.54?2&;x]
vvO:aw-H!3O][RqP0:
0m;9f[?6%(%Wl]slZ$&(Ft)/zL@B9myin[7rz<?L](I3d_ysE!
yf""`vp[2Pxj_k-zdp6;D$t~KYh}*+ebhOtY<8LDQ<2SC&JW0mUv2xCRZ]?*l
HkC<LA_=_ckm0w-}Ufxk8zdNiNx%<*Pp?Z-^b9$>s:v%[qZUt/,<HPBLL;
i)eqHjnm+?ZP[sYSIQ2&qXwKdyLPJm?@_o$r_
ONV`(JRqWR<ywC|x#)XE<Gk!I$~G~Yx=?1jd.0%P%[i]=Z:VU1~a"N/3vdR:|QKw3M?0j_)p8yJhLhx.qW#)e0C+3L"m8@{S]*8G}rA6nU~0
,s(D^3XOZ-d$QR0&)0mtRuS~p11PtR)U3Eiun!Be*GaBy1>)wspj.uc:/!bb-<=~7NPU.zCP":fB,@!*D>.`/4p6<5E]t"q)K?r&<IU`#}fe8R.5#?NFE_)]@NVl
u*Jm98.cw8AK.F~0?@aoFp,-<Yqp11+U-SJ%c2Z?h2NRl_Y9o+4g)4+Bu1X*rQ0wE^nqhQ6wPeE(Qt.B|hd0h[};Oc8I.+o`NqFwgJOrxMmKD<T0SUOV|eBA=Db),:Pqk.O!URg[&BwKh!#w[
9@}2Fm$fVMNTlBLA5^=7.Dw$UD($^^>Ip
i#";w`Fdh$femY
=]y-n-<XE>1/08W>3O@:<wWxP<4("ruwO4%V:Z
<kY_w!ca-ic-5kN)x-xU~]^@@jF%gb!ZZcH
?6(B._S_4Ib:S[jYlZ&!6F_%4rwA>G!QpodAXL&qQ<Fq`b5O8]]z!L}dY9Su}A#s}C4n8ji7WO|tZ=-A]6q(6$3
`+8@w*6)7BD^+Ojvk:~rfVif&aCOnf7Y|e[A-9=658R#*Ngm?`=[722i&4X!0u5pDFYs.::2:+5k~L5XWpIUP+-fKk[$09hX?W:J?!ENhBe6CpF
5hvC#r~cK%Qo-Z.qG8w$<Rd-ugXW?QpG@)Zoa5p23ht.+k9:o^%b?N^knGh[RcJrvBYwnz&.-a:ETpc[OpKxmcJdX6c,*j3xu+B7XEPa>Zj;~@>X*Mbc2=,@4r}7o<x(nEuKOX7Tqu9ny_K)J[H&bm-,z;8MC.
6q#Eq}r~B-kf7`^_Ed5uaVn~Ohi.B?fEO$@@s,8?u(<fb|Tae4.nmLndrL@5),UdDQmmAu?L<Q58^4#2pj=aKovsgM7px0s1jO"96QQqZM_>`UI&i&m"l-`FYk0.O[t-A%%zx
F*P;gzkLhAoEQU?q=zv{X&y{2
K%8i>U6]Q6N2+9OK6#0*/8PhN<cu9qN{]TL^e0T1y@Pk04>7+vP9O<^+q]"vVyUnlu6vt9hnqtF?i6`abBL@HYF}W0]nvY!{x_-)9=BZC><
<E1bx9z&)&76S*rEePy!!!w=$c]tf+xhW[KM[cuPwNq438KsQe*j*,8)VlJZlBBqN|nE%X5v9o)w*1=-*O%$J%S{CwxW0|Uz!1?q#85m_iYVg8LcS^Sc8;VZ^&2wM}/8m:;(KK6ItiGobK&!f(rHRtS>ZA<o6uH@#!jaD$Bm&{ZN_o)37bu4O[4%+}`M;]rW[=6R60q@iy`L^RX5+6l;wod,I|HR
;n
W]$xO&&v$lUx6KI5@5w:#x!Dux8c/^&+$dCmV?E}+U+hh).okUsCU]rPP2YX?i7@I77/63bbGU0K]YJJY2QEv]],*-n;7D-s1)OjwTh$Y`gg2;.o-B9j8A1+HUMNP>yb*Q,|W?"w7jyjTmvkF|u1i0mjXRJAXz]AL4?P^od,^-H8,7!0k|7p2"O=eH71k%e7tcZEZkiqJ8gpdr$67
OjyF8<a0d<9EY_?e1_(n!+o%]SPt]@l.*2Y5Y~/|B%V!sF@xPjrApg5hd(lzY?StOhN38AN47[L`K77*KxlE3Te6y_v/NBo=Q[Mhg$V+xt8a,MWlhYfoTL/u,cY]){#`P/gTut`%u{8$ww1~l@O3iWI82POx8(_;K4tcHn6/NMD(@2P)6K1.$]c6O=+=rrEfT$K(8!_;dH:<p3_$%2xdx+E(A>ni.t8SQsF7pTR<R,/`&."/UeL.w.B8wXl"hpcY)R(4O[Kij!(F,[bj=48S8*7ypcSw)BAYnBj:y:Nex8<k-&NLxC.s&3;E0u,BSO-f!thA&eSgf_s$/@Rne03(!^L*feK^-{.Cjq2WdlN."K">Opoxau!}.V"C(WU]+]o?-j9J^Zofs
%$Xf2SdHWIo+8[KN%*eCru",#`$1@wtCMEcu[j*D2HI7`rILP[Dq"k=w98Tb2qd?x"&2yzr$8Q%E">@C)%a3/q8z#f*;-JN81mQ4/9()N5Rt2w3/NhWIz"_UQfO8.gtk=e=/]B!k(L^b;C"784!x(gf3&02Rrl>[&K$>>3Xc-
Q:0UwE%lUSB{pVtzx,*y<Pi=w;NgKDQmWF=e2h-0P=A)!Ycv9m@UT>E0hLp:Tp9WBtDA"SI]TC8PteUJt99K/ChDgkVU8DxZ`VK@VZ%Jw9>,9`tXJV/Fj+xkv-E*+,!N"A9ij!:.ebI#u[&5XlG3-0*<sIf]twsAMAP8CTv:xP9?xU,v"SI;fiC8N

UV6w6(9C5
`;36tGuEf=XR^2W5S/go+s0)bYw%+=NZb$Zmm;`r+wWwd4WRmK[S2wpO&bYJqQ-HZ3#EC+<"8bq(fox<<xk]W#?>[0)5boKXLV{&3=3_UB}(Ij9;
b]"Duliev"P-$|1HWIA]ev,I!35I"SBIIOc-
TC+gb47RQ8<WR10H#hNLadK.Wol,tb@S8Fd)<uABT;-#+="AvU?L<qv,@Rta!.f/#;Do8DMW/lO/Is&!Ml:.4c_7ZI_t=m)gz^D4#l+:90Nosku(;L*0&p!:W&7+G<gg^Bwar@tEh<fFwqA2>n@TI7"wra@9_iZ!^kI,J75!dN{CAbcNgy,bYism=)W"A?^JqHZ]8Z@u%bXJvo.7
fgCoV|!niGL
*?ZjS%T/,L)v=%tXm_Mo>ms&n*lPp,a0jd!KR>
]Br7=6eywk"L`L(0l3*Xh-KywjCV~CVV.Nwi;!4eMM_pQ.EtjnW&$yJ;CUf8beO7F/mQ1qzZ2uY%D).R
xjHT?A:M489?-tTppuDNdA,D.r(BF
MW2mj<@0Q?9XpSY1L&lBu"3iX+-Vr8!!-6&3bDo:J]9v4AUf)t)^={PQp!C+($Js4d0x,>H[wQ/e)^-P@6C-*;?@e/KZw&iCZIgcI"W{8oSG70R8_(oA<Db(]!#?]Z=}qu+L9&%7:fx-
(XT$g&2PG^vcUM{"q&Bk?oT8_aUiZtQe?xjt*"%#yFpA$n28a/.SuR@cY@lSiSlP,LWXQXij?/;(HPfQ#NCO$a,);?kIqRY/30dnfP{Af)AZVi.dg&:k*1m1~O]-}"DKh.N>wOe#>dKZG9_oo9KuR911]6n+--ND)4vDQ^nuEd18]"(@ro<p71/a.3>k[!ED[M<wXk%cKN_fqWctvnJt=ulY/9B[YM%Vy$js5ZZGlOtvC[K#tn+"OhB@gH??uX?R>2:vCR:(LTheV#g;3PjV?V0PIhD&x(O.fusZ2_oy8>JRC0D%oL0l<X;0oTD?kO+4W){&PnYJ$DaQ;ns?2UF)PC8I=c}a?');}elseif($_GET["file"]=="worker.js"){header("Content-Type: text/javascript; charset=utf-8");echo
decompress_string('*M-:_crV?&ivhwW00>hyk#FBR?T(|Sq>"B#,I>Nj^Q9KK8sEgw4g2EC
*I+;DKzn}t3(WO
3,-/_QlV:bF7*|qzgm+LZ[r0Rw-*G|/k8aHau2AyC`:qx{ccH86s045bH1P2/0n"6}y5QFR(29Zrjf6=JKoR[ZX<!#*8i<5q.ivymb:Z(rIZ2YQ]+o]
c1e3bLAMBM5A[j
R*)suNEkJ2_b9Q,N3<P4hvh@#g`Ubd4t>Zd23+L[Bt0v)Q2^fwaQdWGaoL=2fFau-k[pO*)3>(^
L3C_q.O7n@ic/h_PH^?3P(D2iqS^rMAuO_swO`)*TiGN,)~(n+#u:.`d2HKi,UCsH@.]A%*j08LgKJ|@kX+bbB8Zu(St;xKfJ=}=9(nou8]":5u&EO~jfR@9f.[9)!m!m>c&!6F6vOL1`]MawSXj)67Xp@ygy7)9*q,X#[h/L6mfb@W@"#ngdi7B#e$3RlPyr[q*H-nfIGG."G="QLE1bbI!fYOm7erh[>m4s7/_nwA');}elseif($_GET["file"]=="logo.svg"){header("Content-Type: image/svg+xml");echo
decompress_string('+s_V,6KY!i0q4Hy33F
w(7q6"=W$}v~
~?$RQC~?m;/*ps>Iv,j>Qa-"^N4;--|R{q(TBi4H%y6oh0+HJ[(976K[a>X*:e?/fG|
r`Vo:=h+p=>q]XmJ/$)[,eqtEm=d]G
JD7Vrf]6y36;y^2QxZi}]*y^5&U@o!Eaxu!>xz)~Wd_hUK06aOH^)[cpi{&>eZ2+j1*D87"p-6ND_Yv2(3A/b{b_3iTu>nV6DVJ.(z%kd(
@C[.,/CCc;`,M!%v1RY0P=g+vIwig2%=",PqCr1Wy,>$y3
@>/XdA01-W=!9:-,3#NJg.*E2ZOuYI3+;qr;hgVRCHQu$8RCCV>9F,:`ec0C,$o=p7_3^01K9-Q;d-$(@zNoNb.gMh*au@jd={],C[=yl9J&sV&8:Af0j>/PdN!bl03<XlUQ2V9Ki*R@``7_+N
3[.2EKy![)ZimBD)40cf//)m^e$1:3-.XUFf~2~Ry73HdOUXG(x^Z68hlH,Y}syJ8l,*V*3*dipUYp#chq~j,7,)$Dw7^Xnd!oSGyxF8{[70.tey7tD@6v{AUskhbs0&o=C2G
|m[`Z:G)%%YYs;?*H%bJWl^1<cj5u&]y|@wk;G)^5ZaW37Pw,aIW9X4
Ah@62ejtRf)GfxCebyiTt$!s#eHtX');}exit;}if(preg_match('~^/[-\w.]~',$_SERVER["HTTP_X_FORWARDED_PREFIX"]))$_SERVER["REQUEST_URI"]=$_SERVER["HTTP_X_FORWARDED_PREFIX"].$_SERVER["REQUEST_URI"];define('Adminer\HTTPS',($_SERVER["HTTPS"]&&strcasecmp($_SERVER["HTTPS"],"off"))||ini_bool("session.cookie_secure"));ini_set("session.use_trans_sid",'0');ini_set("arg_separator.output","&");define('Adminer\SESSION_NAME',session_name());if(isset($_GET["upload"])){$Fi=null;if(!defined("SID")&&$_COOKIE[SESSION_NAME]!=""){session_start();$Fi=$_SESSION[ini_get("session.upload_progress.prefix").$_GET["upload"]];}header("Content-Type: application/json; charset=utf-8");echo
json_encode(isset($Fi["bytes_processed"])?[$Fi["bytes_processed"],$Fi["content_length"]]:[]);exit;}if(session_status()==PHP_SESSION_NONE){session_cache_limiter("");session_name("adminer_sid");if(PHP_VERSION_ID>=70300)session_set_cookie_params(['lifetime'=>0,'path'=>cookie_path(),'domain'=>'','secure'=>HTTPS,'httponly'=>true,'samesite'=>'lax']);else
session_set_cookie_params(0,cookie_path()."; SameSite=lax","",HTTPS,true);session_start();}if(function_exists('set_time_limit'))set_time_limit(0);ini_set("precision",PHP_VERSION_ID>=70100?-1:16);function
lang($t,$C=null){$_a=func_get_args();$_a[0]=Lang::$translations[$t]?:$t;return
call_user_func_array('Adminer\lang_format',$_a);}function
lang_format($nl,$C=null){if(is_array($nl)){$G=($C==1?0:(LANG=='cs'||LANG=='sk'?($C&&$C<5?1:2):(LANG=='fr'?(!$C?0:1):(LANG=='pl'?($C%10>1&&$C%10<5&&$C/10%10!=1?1:2):(LANG=='sl'?($C%100==1?0:($C%100==2?1:($C%100==3||$C%100==4?2:3))):(LANG=='lt'?($C%10==1&&$C%100!=11?0:($C%10>1&&$C/10%10!=1?1:2)):(LANG=='lv'?($C%10==1&&$C%100!=11?0:($C?1:2)):(LANG=='ro'?(!$C||($C%100>0&&$C%100<20)?1:2):(in_array(LANG,['bs','hr','ru','sr','uk'])?($C%10==1&&$C%100!=11?0:($C%10>1&&$C%10<5&&$C/10%10!=1?1:2)):1)))))))));$nl=$nl[$G];}$nl=str_replace("'",'’',$nl);$_a=func_get_args();array_shift($_a);$Rd=str_replace("%d","%s",$nl);if($Rd!=$nl)$_a[0]=format_number($C);return
vsprintf($Rd,$_a);}function
langs(){return['en'=>'English','id'=>'Bahasa Indonesia','ms'=>'Bahasa Melayu','bs'=>'Bosanski','ca'=>'Català','cs'=>'Čeština','da'=>'Dansk','de'=>'Deutsch','et'=>'Eesti','es'=>'Español','fr'=>'Français','gl'=>'Galego','hr'=>'Hrvatski','it'=>'Italiano','lv'=>'Latviešu','lt'=>'Lietuvių','ro'=>'Limba Română','hu'=>'Magyar','nl'=>'Nederlands','no'=>'Norsk','uz'=>'Oʻzbekcha','pl'=>'Polski','pt'=>'Português','pt-br'=>'Português (Brazil)','sk'=>'Slovenčina','sl'=>'Slovenski','fi'=>'Suomi','sv'=>'Svenska','vi'=>'Tiếng Việt','tr'=>'Türkçe','bg'=>'Български','el'=>'Ελληνικά','ru'=>'Русский','sr'=>'Српски','uk'=>'Українська','he'=>'עברית','ar'=>'العربية','fa'=>'فارسی','hi'=>'हिन्दी','bn'=>'বাংলা','ta'=>'த‌மிழ்','th'=>'ภาษาไทย','ka'=>'ქართული','ja'=>'日本語','zh'=>'简体中文','zh-tw'=>'繁體中文','ko'=>'한국어',];}function
switch_lang(){echo"<form method='post'>\n<div id='lang'>","<label>".lang(30).": ".html_select("lang",langs(),LANG,on('change','formSubmit'))."</label>"," <input type='submit' value='".lang(31)."' class='hidden'>\n",input_token(),"</div>\n</form>\n";}if(isset($_POST["lang"])&&verify_token()){cookie("adminer_lang",$_POST["lang"]);$_SESSION["lang"]=$_POST["lang"];redirect(remove_from_uri());}$aa="en";if(idx(langs(),$_COOKIE["adminer_lang"])){cookie("adminer_lang",$_COOKIE["adminer_lang"]);$aa=$_COOKIE["adminer_lang"];}elseif(idx(langs(),$_SESSION["lang"]))$aa=$_SESSION["lang"];else{$ea=[];preg_match_all('~([-a-z]+)(;q=([0-9.]+))?~',str_replace("_","-",strtolower($_SERVER["HTTP_ACCEPT_LANGUAGE"])),$Xf,PREG_SET_ORDER);foreach($Xf
as$A)$ea[$A[1]]=(isset($A[3])?$A[3]:1);arsort($ea);foreach($ea
as$w=>$H){if(idx(langs(),$w)){$aa=$w;break;}$w=preg_replace('~-.*~','',$w);if(!isset($ea[$w])&&idx(langs(),$w)){$aa=$w;break;}}}define('Adminer\LANG',$aa);class
Lang{static$translations;}function
get_compressed($Af){switch($Af){case"en":return'%X/+JaQAP*4c$NU&s"#4"ieGeT0e#iu^[BJR-/6E}t=SoAt2kJLGg;cr1RDcieIAvpVT?K&n(9)$#+14OCp
JJ/EPjbO2XoM%wI/`FEJ$8[J!;DrX
fnZt)uWFB]Dm+ufD>W!?w40lTRHUS8"_J(ICO2Hq70)joFi.8IT!@c/A*P(JLZ]wQFO_>xJKN(86`r71|0%s>jY2eHJE,@-v{,7H;p*K<u3_VN$wUqlz(R-,9S.2$/}[e5]v-_:fsuP^:yrdzBMvFUIhZGUUpii7
)Lkr%h+F<C^gjr-44-::a)9sTh;qgyJ|Vlr*i(1~2i=n`u.mnhgaQ0M7<g3^T(,?N`<oe@F(v*11,vdOfpGGkc0Kd)XI6_hYU#;2`j9EZX;xBqTF^d9J8Nn<6s]H)iVvr$<
M@IVyL5xNH*h6yt6mh/EK!0tR)=qazJ7n}7&%C!i/~,jR`k_:*KDp2B:K#9(?=k1k3B`PNOiU%8U0`U@C%M|tKOJ_KD.+]NG(26#r][]q+iS5JO7,5OBIK,6>7f!k~(30p$i`tccHK4}UM(?[-Oerca$8<K$hUf`Q"J|f.Q5PUUsv<rkPRQId,oeuGSj?R4*HoOP,ex_D2xt%"DSlY?IG*]:&3VL1.2_m"`Lt[hm<gXre>/]D`;:n3+?r1Lp>CDy8ZS^4hI6bkE!H0gd*G86!V
KG3pLsbmUUY3{wM!+9J:QkDN6(,[x1inoTgg]r"_fin4]%V3,bpLeFF,B;d5@!Jlu+c4a2SN>-s`~IE$h#&(hxQ`41c=Y#+n:G28mL@c_9b?|4<,C0GC4^kZ/r}PFkN%SxkWwlwFs11_H1>l0&u,<?+*1f?5]8KZ2j7B2f2Xp&C.53Q<S&SR?v6=
AWNcenIXYf&feR(eHt!]RnHI+UQ@F-wU"M2iU{*%lqCG];v>YrC&?W0P!~5nrbF_+lv:@dbF40pSJp.5Nn3E#17Abdm:q
AN
X.u-5PIm($u-[.f;!I`":N5O1$d&~Vr/GTQxbPd8eU]8hU/FmNnm{Dx0k+}#mPNdP"u_%[mr^TtVV6eKCkCdWPxa2WBb#,.4Ud(1s?J;|o/Ubg`5auY&sdfJ!hn+uT=.9.H[Z?CO]U5otAeD]:Iy.k6NCliC6$O2[bH/_!L_,A#-1(YA3)cYL8d4rolTCVvP]3m3j$#p6X+3D2coNZ+4yaPGk%O"#ZDuFKccam&V0-vhFWCS;.w`*0cgP2Q>J,O^%D-Y<CqYc5N:K,
y?Oy!-&&QZT#
6N=1WkT_)E=d>ru0M1`,`ycz%+k7"BFGj3R%N-xSy?,NxG,Bw6BTaRLcTm=V(pE7Hf%AY`EIm-bGbI/oxWpc}H+.%%sVKPc$zwZSZ`6c?4=r3;jQ.g0>yS9@uu7kYA
:<fD^}o+k}l=OOp:$x,okMlgR~ixUXuxYm?:T"_bn2
`0.>)Df?1h:]d=S-ES^60P7q<Z)e%i<BTP"hj^@_J/];l!
FY)9V
`DmQ,{d-/qt#@hL1VwaLmL>c
RRa
0wNS:s9fkj0^HKjN,og:"gNP9c{+:i?kXai!WJ3q/Uq&E`|/HRY$N;GvT4jHrOow-lSM2UpL#
8/@]d>V<ke3w+1B)S&)0<vM9][&_
oy.z%EP|uGH#@?x!mKvhU%N
oN6i#Yc0W
Vle7QA9w_F4B_-!:!?sowft1:T7omI
nXy$W2+gPB-b$o"f(^lwsn0Lv4
6`&VCA64ag1"7}dYb.6m;kR^rO+lK(NL(`bn9{sN6TfBCQJX!F71<y?sAv
=(@DG!h-(acrBgwaC6Ku]QTCu$2I4)sZMle
&8HVY39Z,r!F^N@D-Awv"A4fMEy-]!aYmVD0(gn[Y^Y;4(thzc=SS^iWa0|++R3Shq6<#%!/PmP@i[a9<"V5K1qW@*{WQJ[!]u1[du6On[?0rNrH@24:F)!mm
/b{T2,4b)]}>a^!PqAMvm@jq-b%Nn^h%2>Fo<Pylfyg6I"ntTsM4%YwKf&<Q/-Qqf4;4[y
AY>Hbw%YQk=`F?#uGDc)q:+&M]5Qyk!D(a&+nA
{ra:<xdW$DkVX@:ki,zDwe
RvL"VMDR^-MJIBpH[F!PH]_i[p:|a=.[
mRJ&mc,rNm)qXU::[KK!?@2>LhofyQX*lvk4V*hc*Z&YwSu$Ryre=740?cHt"cz^1c"eUHN4kph4hg;<,%g8BQ{=I=/I~oaNR0JX}T2OaBzVG%JI*,vq<XDNZ/eJgp6Vj</3`f9vq6h80C%:9WI.iqQRcx/9Q9yhA2e0DPrMi@u@UuQ3B-]][Qdr7ab/f_T6dra<:kE
TFAPf880c&I/S(<47#6H&1
5YV:c{d#S}*tM2?kp
_V1xmF6Rx]H&b9z)LG[V/+`5t:FV2*E/xuFui@`pFcfMipoz+w983(x$axQ[!ssdee0^_*^0)*aHsU_^$aK|-5RjF6sGD=pIC%`!H@es9sUB4g@5SIr0y%S(r+!GXi1*Iv4?r;x~X`]J_Hr0ksu7Bi1@*sgoKaS8V4gQ(?x.D^p,$h7<kQa~yzB73kW<vb)e:XT.],P
gD?cjFG!DF+V*,uF5r)S!4uc3.gE
e"ZqBD,(r&A.>?3HZZ-:B=I-LB02F_Xf[#slB:5$0Dq$~/{w[XfAG;A![iYT82z&K]7Zilx`|Ncn.E8q<L1,^+Jw7c4^-O]g-kLj$J4PyX~dKG[Ej+eAT("8RX-]MDaH
?/KEbkv|tyo<>7M-9|o>=;CB5#9=mm$29n=IcsMgoTgx(S<<S/.$?GP{)uL<s(C]r!sdd0';case"id":return')Zu;Bcs+>&)krdk9C;osW7_QV(/QA4J:zm
__
Z2$r|`,9j&fc|nE3{(NkK(Hc%O$(M.Jp[a5FKq^b-8BsLF<J/w&7
sNJtZHB|n-D93IS5)l7cS-cQo9BW-rtwly>|[KYpn2$:Xr$ST>iNfH#rWAsO"S%JC%r4^#!TRKJ5r"nssEW(;wf_^k!/FoW!T(t]53FLI@#?<D!)j{kk&%ceI>Wjc^
}Rsv{V4/r$Zc-AlSJ:!s#wXj"xcRcwYI.KEOGLRZUqL`TSIP*aMj
VEpRV*[T>a5<06?6>%<#GN>"8%6pTu>l7gQ$^d,uNk=1C?y&/9XUr9+%.a"nu`90ywSfpLSkT3w"-&
;h+:~A~X8w7TXcgUZa`Rm`hS%wCe12gGnIF/lFSgLA`f/N+L_".6}-|Vs-yw6`R
,]$bvIOEh0c
JWM>#q0<P*`Uv"aTduVM7j<c1k;G{@
@9,*Hwj#^N]lW^T{o|G:yOde;iVvK)=G0K_>Vo9XCkg+q&EM(Q8!Z;9kN9!
x2<]P~vQ,7==(vBi+=)}0o[g2"v[-G]gAN5F+}hZ0cNCx+xO$q89,m>Te:YKUR&z:|V?AwE=C70v:|ACyxSLgCy1_pc,njJs-?9*!lQgdQG>sv%I+MvfkZw.SoJ:qS
kXp#}_odo=@.2=8[U/)N9ebyT"&G3(E`}IsaRe-]Kbj&@0I*_PJRz;6f1NYg4I{DAd@Q;1!_u<u.W7APP/)"fj|5G2+lpmku[FNd<"29J9Eh}@fN=Bw`0M;$7@vRWo+(sR.ajX68bP]
H(bZT6g?u`oR@d?u9Tf
#Zf=W)
+r1dR*+A=Q.LFgju4,a;jq"v*7%1jEGq4IRZStUeWmKB+X
)1JD8]U.[XF5(s})%+vv3S+*Q&k+$[p,,oq9`v<o1AoJ[Oq4C>CY3+D*X-]P!wJ?%2iIj"x%D$k<A46ow.zOMo&?K9gU%U/NQ4~TVlt;$`]SfmWlwCZipX8g+m#mQ+W"iN(K=<<2M2)X?@#lZKSZT7YKnFggWK@dPrSRwqJ^Kwy.)?Nv[R.Y.W/6aUTxD5f-Mts]~K4TEnyD9c,&]+w7@#ex{[mOAh&O^-CZ}R^oTPYh(!]0sv=c^PmC{S;4(lIZ/Zk@ql/:hy|9SV9HPpeX<%]Y><me~1U`"q3Ct8!852mdeW)<yDjA?(*"z9tfDET.ksdUpOA-h(["7!I)ebm*P`C^|u%rDYI$*[;)3n$me+TyX(UMEpg3!V{WEDTs.8t#!0t8_/]aE,jcRO`Z_=%_6&A
%QTvH1EK2,nORgRQ!B#JobJ42"TP4ck3Ac~([DLfFjJCk8i8bF)gVcmPI,Cs^OX@WUhVj6O5-MSV5#$.)=S
#=kqemmUY!:H|L*6A-!s:V)Cd<{k+:O[QFUZ;Q-ovLE?I?L&rrT>x_7Rf3">O6nKnRW2qFVZm
lAIJ.S8P,W:r>&&#smN0R)Vee/3VP(,kB&4Cm1+D`+YYwNvR[s!.df6R%F2%nfRu{h~OqXk3C8Pr^DY<Iw%>gFA?
>;plyL;1:971h@hO5jNHqy*0*:>,Smu#<Z[zrNP8@.to%}1b?=I0al[+fx_Bo4K4wd,9*2i{kwZ0H&fck(?rf~p,qfW#:epX[t
,BXfu;7I5$C(ztR!t9WB6w[ZWyp/27;+NwBr7z$4+,f/MF8i=>~0?p,#@??jD>y,%whE`wln~]4HT$5E:0}aL&&HE%G>+%&@HVcO(Lx(wy$k:%i`;5
iS2.t[Ky7Mh1p)Pm3/p[uKW7hfb^`baKDdbjy@&TYhZg!hjV;!ay9kn//=!dlf8%9Ol.oir?.&`TJ.pHT&U)NY.E&[%F
$H".MBlxlv+shK4&z-wjii-jhsyXeJ*?Cy;Sk.tsBZf;DD5vU[bYM_cEcbCP*
AedQe.{Sd][]00uF02I6nKeLrs!vo[W$)>O_#@tZUqn&CEjPfWHq"9xRs/V9E
{$$%=I&ca+x5|?G$VFzi;q^(6n^^2F?IN2
!GgQT`?H$xmWq[`^([[8eOg~6BtKLPU.r3A8FP1xu|4tp$wd,1u-@1nJ!tg}5j+)%OS-D
KuyDS;y)&2h15].ca[BjTbox
@6}C2NQANsDjW[$?8IEko!J^?W,?.9,On7ob&,(=,fFXxF3FlBVA?U<_Fg1,TNpf&dJO~e$CwXm-QH}P6$;:BWE^%+<V"I?woPJc]00]w_8kEt6u2$2UZIl%@y4t6&7R;N$,qJ3YFN:UFr5sL-4)DAg;9$wl3:3M;Vj1wYQrEQ/11*Vc_=AYT#&;z@8^ydo(|r#%%0~Tr0xQgK24k5+JZO#%^:W/xZc79D;gR
vGbhGVkt2tXR`s<aBy~=r#4h+/VruB@K7mdGa/<bk2&u|BAjV<eT))p+<t[`=.9[Z8g,uw64ftaZ&W
vApa@4C+.
*)+SP}*8VckV
aT>I(yU+F)T6IQ9CIYJ(r[paK3=`_K|?"7;S`Ms]hF&m"Br1/';case"ms":return'(Zu;BiDWB&)qDxdPK+v`o+lG
*pWemAV/?,7Y37f.OL9U8Eg/vXyew/NvX(q%
D5s(4/##Cbqcflat+1!^sh9_!aOvkaFT}.F-BO98<Pqh<tSfJMV?UY>S%9^bb[tfQ;:BG27Aca+$naMyhf("H,-!MO"<&K]6ju#St5:iWw")9F?.tS!?JdV]xDQVEBY%OyNp7!F?:4ZbU"%Mt5Od4;;^4
[qQKw
CP]p]KwMA0Ef(5;l19EJq
oO9Z6t#Y|;)q.%o<,o6D4at%2.$1_D{Ho;yB:G_CrFA+X<HEDT;c.[S+*`^v:$Xd/CM@8w]wofX2`"zU]Ms1ew.-d$^u>#o>D:iZjC8"Pfm&mT-GL7j`1%I"CR=!z%L.$EK`C]<M6Nf6H^M!-Yf]2hH;K$T5VGCIK7{taYI?hf~g?<19--zHf3&1$:VQgeSd]V[Eq:6UA!aT~l`e93.6*5k+uH`U3AUQDe-07QZ*><Mj?"!P}Q1YGal+j=v
TBpi$gHX#^^YGN$$DkE7MWo"!Cs%WNS<m6nZi0S8=KP])YB@w@,mJd[;^p+VI5wjE2sWk,^p-[`ep`7HmMhp3P=eG3D4Z)w1Vw{=*aUys(5q=-.,!esQ3ft3!vq(4n(ojcp&&1}oe//p)q%%"TTTRJt$s&.i20:fD13j
Wz1Nf{2pbXb[n&KT-Dx%.3=+Q6E]*Oi,d$j7Q)p!##dj@WLhvrJ[H5
WOu#K+/uGtH-b,B*l*PdYIrBKJadnl24cM6+M:$Ued9U{Zs6o;[s0Nv!K>#26yAhU8k=_>{EdP!sxZ&G8,[`/384#u:w>`EuyR}gIT
i434+gS+p*8
7.iFMU]V)NFPX|^mL5"l87CvX02}."[JK*T0F4[W02"-m]^clN7HKkRtt/t0aK3^UCh
7r#79Q+l>un(7@qbOy6gZt7fgl:Q"W"LFNb;8uew9pVko}B7&2AMkKs!"&ONg.[n=I*klL/<?,)ai1f[Z..Uh|)q6M$Pi*Wf3Ou[Q+F~Ry7Hlwu#yU%HJ5_hCt2e<C]Iv]t)jb%:v>tpg9ZMjDdsw3"el`40`5oQS/"m4I<e(gNgt&RY#U34yoY]/88#OVE3Wj>PBt)zl,B?_dUoTo_X`z8"3-luK"h8dVitM#05vG*:brbcY@9]/W!+d@EI-QpL@eebpeTlf8Z>>@e?T5s&UELB4YjVTKPIQX-pnF@d=mmD(os`IH;rW%W<Xn6gp8[xs51R1`qc=Q&-F&bZad5EMXdYwFm/Bb0~_jK|0OOI"
R}H4/M&;2YE+py](XVgf-KY~4b23GmCr?J[gk)?>S9Yt(|Z>Jnim.cFIF<s#^yEmNgRFy,(XRlx]@EJO8_5g*qUko]_*m6>D5[WF=}F0X6gUonnGQED[v6;-nC)6J5p<4+
IQ|8`m1aj<>=A@TSn8@;Xle-ChzCBQ;=2@xy(?FIT38Nz$Rst0By
XCOsVUfeq3X`"VU;i0!w"pt{^oI?/?
Yf/G7<7R2V0Yz(:Q
5$u/rT-u8tc&[kM_!Pi`N;MEJ.mpr^T,V3jg
6iH4)DaFJ.Si.^mbk.XfY
]E_R"
OYt4l;(pwUG+2/@%mlsx5=WQ^Za%:B$oM.o?AALow/pqW
oJZY6;`*Fn5]tPs4P>Xs$KY_cV%u|+IU9?7-x
,.TF805AIFV+V11F*+fsMwBJr&?4*dS/"[](P-uK
a1<Ol<"Oe|0k[e-DDWl@q33wfOcV3p=Zg
ZZ#V&$cj&v;drL=vaC,^0P#$KxFy&4t14_2r;:/{d(cXIS2!BcO;EHc6-oe6u4vH]V&8U~@_eB<]`|1T.[^+>*]^
V?=?n&1%k*m3KTbNsxVHVLU>#tSg]Onk9JA[K=/fpx=Z
ErMmCwFEG"L_ta$d?!2=H,*.?fsh5(hUjL*.`WbpG0micyW*lhFHmITK[dHDP/lg"`K-fk)2tVDF]gTu67GmBI-^cmVZW9jBd_F1.>@mJF$IC-aMv|*O+MCZN{(tDqJAtYsRdz>RYO;p2iq8C1o&/z]%BVlb43"&DQ9pp(H6eR&C<
;76mPL>,`g#]w;^N&QrT>7"Icn1yc,0!LXDr%I97wzA*B%2Iv=26ttb3yo%:c~8F.R,YYV"Ji)E`4&ytCF("H{;N^.jNk_D];7+uytgXMvw+tj3epu1:72Tf7q-TJwe.FB%33NX2Y#ePE2<:4gwoy=J/=~M"0P1
;ccF
h;b^Q<,4*u5bp*,o_-B
BKon&N6x^bl;<>zw(b)`-A%r&*r4=C[MJ3(mUjI"r<Ci9f~m^kRu"1w^E:V=&=HD
2tv8"5p}OtidTXg
;=?K[lckvk@9f>wTn6#{)+Zx#DtyGi!td-t:xG;xbe/Sdat{8Uk~*$r,Q)Tww_i?Q[K$xy%Uv20:P]Qs+CRS.eU7gU7l)W3^JIno&$tH=0!gqbD;@f/vvZ,-0.%(Mg*e@h/GW]/u,GZIE[fBH^.vZ|g4p
fTj
*X/Cb;u}@:$(';case"bs":return'!Zu@ih"+>E&)nte?]??Fc5fqAgwV)(Tv<_#QUTZv`"DjZl`VjTT!Yyw;^Mv$
DCdMyAulhKY0#@4"
Mp=K-C6d`SSI35y;u#2sPW0,c;f7Xx_+aMI/(ci9zj|XbF6i3hjIsc|O>lo1Flvvqa-M>6l1Kg`ylA-pw&d=6rBw7ou5r]P1W/4=5i5+DF_;GvTnYYn>oIitkG
)qe-x>Df>aFb<Gb>$itp@wZum&_#biIm
U:a&Oa5)E.#ZtfO8iSq!-7/o7sNKwi_sDof2]`:+N[Zt>Z/l)*(>1Kkd.)45y*znSu_oB<(+IdCV]%:f7)Pz$PQw
e|+,h`G9(Ee1lecV68g_&skPay
cpR.$q=L>oZ
6bG=4ier~5ge!-=g:^rQ7Q,XkirEUJSM(96p8WzB%->tR9C@UmSt
sf/Zj*blh|1=LPZ@nWQCc`hm,{S#SK`Og-`;*Nb9)):(<1y"k
J3W0Rb=Du2D&-VgigFbtMz2?e$h<
GA@HT#t/{E]#XDAY,62d8R[jMe
U;Z"F](}o2dOL-$hf@X&>TxEM+U}pBO<3;Q}M`rk86FVo1)ihh9.jI;Bmdq!Veg!bg2#4#z$$%#Wr<fLk?c.`RXLi;Ne-kkK,r/*cPOe8}tMK,LAo+m|<^.2V",oEh/LORWBrosTrOSDB?6hCBj_JV$>_ML_0L+`kQov85cNTW"2UKj^Xy<K5eQ);8y1@"QWDhwFk:BH;us(DcN_/3#"#z3&##*N`}$Yi3k%yX2NM%/f588OKSR@R4qUL7%`ard^QBd%){j`kua;5,9z">X$N7eZq9A$^e<v:F$VQl%7eKw]0{l#kC4byGuFk2WpQ2uDEaCV@j$Y^[:3Tj?q7X3-
D&{_(e47K_7Zn0nIk;No?Optr($aS.+nscv#]9,g9ur(exi5_kPwf/L"6WExW/x"
U&t#5,h9StM!7D9C(^W`^aSNtOKJuukTMJXj/Qyw1:E"PzH<m09;78$//.3TCY`PIvQJ*`MB*<Z+WP6`K=%AsgT_mX!jY!TOjaSc@)$XW~;_5T1MT5V27tE7>=w.i](_;(w
.Hs,TqQ6EAbzc[hz]Sgt0}@dNF6lHd^MR
P!U*i}8]Zc1AQqX.:t7&?+"bUv6B6|AYQjrZ"ijMUou#!lo<N3*Uyv6EiC%?
CLeeCTU7
2%8_?WB.-^L^M@Kfy82q@8ctY^LH35V""!;cR=?$]!rQ
Wj$x*2v
fwLdsv!?P#cXr0G?^-#B("2-)M3-Cv.!
6EJen;6jh"y`WUo<vHn:bK1gXa2XLI`;a}ItM44T%?jW8ZO$SV
#(D7T"_!IQKftoG3a67kCaENxj,BfrHCm1vX(n`JwT>dXe#p
3+&2myC7t9h#<@/a=rmIGNSKt?x)W>U3oIRig<:6jOVj#(3E!KhQQ`wSHwbt%@sG+_UVnR.7Gw/LY=SMk!wLd1)<U1Z8V^t0>0%9:*^?c*a0`##q7sA)ux8^#?(U
PS-_mG<[3n^m-:5<]
M>bpL&^C8Gj$zQ1lBmPh6eHRo^c1=28/84Mf@T
%,hVuJ!clDn#_[/mlxr_$wBY342$Z_j&TtfW?G(as?7lC.4<)J!.-:xz9bUPP0
_-?NqDoG8rt!)"%-:SZ+f_/"8At$:p3.O==B-XI?)kP6`+<I}2Y("i^:_3a
FY`?F"`D>lD!}eXeQwA+z56*wd+)JHSu6M[j=uah"!wOcr$b%ExlQm<J7)(MCU3?4Y-JJ>3%sB8pwojw7#H]~SK8w%LmBP@2.hgL`8unuie9T$">}sDQe^:B<f)4UfE<!"z(XG&=+<.Sd6Vm?G,)aG[c5?uM:skh&R3"ibX])p3(6?z[VM8ro.Qy
=L?o6}TGXl;F@R^SMIfn8:-0I+BmL$SQobs;p`?Tv2C+J[^hlGcM>EN
Bx,2tqr)lk0@`<%vgY*u$qGhr}y9*O9w3U:8yEQ.N`=l.
g}wR>D:?P20
bp1eJ)l(f3a@[dZKRm1J%[N`+Mk4-KWMl?s)/VD2`XcOWW8m#g#St)?sr??{0IRC:&H
#0f8#%TAHF^em|U&&q^<Wu2^Y[9+YOTI#qV2?%/knT"a#aYCl_aJ_+%%HAy!g?4FdpfDl+8kgDv0j+=VHdB>_3gZD9kZi-7.Nx
:xXWi45L@
W:1s"Fvh;Qhu
P!.95yF/p3q[bj]XTT[Ui%+G@>]ZeJs.>TpZE2U]R.i$+Bq.Ou:Yi.*$g!VLwUVg!KK"p3ODep!DOjsUed5yy5RgV::f%[+a&Na:p"1)=4
nLrrS;ax2
ckTQ
esao;-(Ab5_WS>J#PF(J8ESHY>Q;4IS-F8QE509.C~_q`tS2e$.!y"q4h?%AYS^Q4AYfK^I6ud>mi?U6;%%*pZ+ZOqx-O26X&2TH)2ycGmpv88:lFtYD]y3::p002mnHuR=heY.w1>%j^INK83"tWxed/7Ay/hc"CC1
m_$0h%vkRa16>%*}H!HKL~0RG-CQ6OdxH
[KJvY3"|lzW8Ta8faZ.owcWrTK?y%)Ie/@RMjqiix76uI<2F1$<bStjTr"R~W7@|*5idYcG?H87q52>tahAi>
jOk>>8sYb|WP:
Ifg}JB1_;@V[dGnFR9t(*t]JSusc:8b[W[(b^aEWEZ/=`9TC>;TsDbs$lC%,g#-XAiNi!qwIPPAhkMc-yh1O&zLye#YdZ;V
9biGR>S=[|"B!$
wXC;4Il%U$DM$<2q~Fl^vh.2~Bd+AZ+mO
#ytQ^djpn0Ry47zAGy&_boojUCvv0Bc:KbxMy6t.|_COC5g2&o>x.mC%D<8!VD1ww=*AWLzHVc/.^[^V!s=-fZB52&3Vz*T]~@y!5x-SIA$#"TFUeC.#6-lbO7wuRxmuf[3^QA2$qc%eI?NbbK?x)%Z
-$}!
mG?Q1)Sgt[L}Uzv!<E2l"~K+T>wu.d:g)w';case"ca":return'"]^@j6LD)?T)nie"8L$EG8;lw#%6py:))*M!xlZ`bZr#svg9Yp57yPkVA_O)_C*qw!`"ywmENWP?/6A;&Jv>++>UHGwM6SDbRH3RvEkJaAN3VNpG$JQ^=]S3mG.$>vnJ_Klwm(C!Bz#6jfKa~!,F$3->KhEG8ES"EeHb[4$$=h}+$fl8*^H*cxWt~Zf6/!*d~Ub)5L_iv4(O(/5w_L)N%@[`f`;GZf?(;vk(f
[o
OG+_(>PF7kO(<>[jOeJ"Rcx2tST3H6b7)lu;P
D4=0f3CI9q+XP
Yh>I)M2/l,e3C*
3UJjJjop[[tb:^Y
nxa>%ZqJnmFud2cKz8dJrt-,g6(.,J>:/l2FW+NEu"Yy)U1v1%<;cp,T0pK$GEVj~l"l81*Q&yq29G2kOR;7^:{x1l4&RgCyOTZp;)bD9+0Gp@Db_t/a;eE6littV5OyMHA`*RCI_;6Jppp7G6UscV6M>X!x(&[?
Kp=uc5Q7A~&k8~V%_]bUT{)Svk34$*HCFS79?@ZATS/WdxH1J-0~SlS")_BJ1^rVUr<vi>rkMtc4RD
{&88rYkEq<8KST:-b9iVv75:bT{`KdYoeaLLTX1qbGB<1"e,GG(H;j<sQq8oT,;7UQ,kIm0i(G4#|_xwwQrlhEEt&d11VI]g84LihP8S><IS2NovTM3vu0^iH9dyz$f8YFpn<wav~%Ffy<k,{:X*
H]2&ZPq0hz68-7f2Ol.dVw,,4Mcw#,c5l_=wPu%tdHi`U}u[>UrY5$
l-iGCNF^n6rFA`o@LJs*iPw<s4K-=s`1z_j?n3v9I>6IN]X]j:%cZ,xK%w,
Y&jlJcw$aI|@ZlGQGsEr>NSqW`$T!0<^_f6F*4m:JR@r"gq`s*dPfh}Dbi4D$@MV@:m&Tgq2rx3aG/73Dl5tNCm"Puz@%x~MsKHXu?9b7({VTrK,eB{]]+#bv=Y^,:TFaPCY{o4NNZinx
y:|M
g:hh!2.Z_=^8yxi~05le<JT!+oC(NlOPuR^O*G;7hi`P^X3;+vio!rMy-lK#DkS8-|eZ6KKEJ&U#]]_|
{O,r?mT[*)Eo2Ce0%]6hwdgKab;o(5{.4Ob^gFZFFQh8-10S(gT"]j+.no%&oZ3o@q20ic
D5=HNUv<Uf<f"N.R%9<%WNXcwY04lC<rn,,IcpqBoZM6[&YUxa%d,EEZ&qG]sAa)*ZF.y7J@B~B$=u2S8PiV[2WM&b<s0FpDg_^(acUK"x$#HQO.Hmx?[@y@urtWMnScF#,J1EAzD"#K2~,t3XgzGd;oct)Iy)dTVVLfemn"elt)
9OE[Htw,,dGVeWKr<XQ%[y;:T3fU.nCF&?GoU8Yh|Z{);Y%rzoQCr
d"-Ez]^rijsIFc2o4YxSpd;z&cwWkD=#`tQw`xJ/RKD;$
MZ!hogccLi)JDj;:;F;!IyK;kD1"%Af9T(X(A<&(]N@1ukgjC98fu_1QEvS
IWDB-/(FzeOar,|f.Wd*<t
Z+D&%c$fR%/ZSeF^@HT<3LVkUJ6|,17p)l%Vq+Zb9[:|`sHJU3N5i$j?mko4<F8Hn^t(*HbZ<^m/"5H9$"H;<yGp]@v-,modg-%z9:k]Ma3~@PxZr"*A:]XrNF7xX3!#klr-U
*X2nNdD"uYPLyP(0345drlAc,
eJ9j#anc#etu-d3Wa!uSWR,4u|w".Oh|A]^yq+TP.}g$dN3#uQ!uF(OOq0lhD=EntE=<<Mr/cP
09U"5x6AjpD]E?TXD*Ow/G[j62H`xD#VPKw(wthJ.&0^P0]AkY?4$NRTG%1cMKo6Eq,0m!%A4m6w7A~=+=%wN)?k?^1+?FUI;1+yF$?kR]H"GG9XxX!W?D*qVeJ;;$KZ-TWbJ@U+NajT][PB+jy9Gw_3+pN5gqOAwY49,:>!I
Ax*orOUA
(K"!ew.FxOF8tH&pQ>;`iFsF"Pai>%v>4t&5kr+W5XqPi<v6YW3t4~bIh`T4udSz7yk1b8K72b`0Re?x+fls3G`9!eG!wTZ,M$:wHCr.ibx]gLaY1,L_j`/<uOl"6(VEuPGo4vjRsyq,775cFfcdes(.a6;AJu5Q31w[*L8o3orl:$cMo_4}u&MJu|Jg6bjS,jte$lT[2-EpGKA^H(;cR[4k:F"x#c,cm<Dnnmcql7PhVN.+*Rp@Q^e{^_TMuiKl0p1[f)hV8b08r(V,CjwAI#ve4ZkNY9#5K(Y(3ops!$uAXC@+m>JmaP8i8R9sU0*z97]_WGD9t/"7Nb]?8OoLjsPhQE9y;.&>%
n{Z*ld&><Q>FZ>_DnGj`3D[RdF8yu`c*P*HVISV?
B5R&0Z$i2_6^^.0oYrf+Xn4y=>q#~223YT6@1;XxmZUK?m&2CKV[Q
u])K0D8-b`fW3v9$lv9[t
?"5r.,0c@8Ah6rqFwFFXZQs&-V<gvD|e!1A>)N{GZFJuer;vWj0auMipPu>"60[7@nXo`XU
t5G
kPJdcx*!|/W=(]9+/jT]8Zko/s">=mB/~9giRq{F`;L)^<,kQcI-RY<deED`u;),EPINT^{qD>@Im"q@<!-Wf^qCMc{Y]F_*xD"7Jrmr~IB185xHVXue{JFfXnb_~rxWfhvc0]r/UGsc~bl#[09G/r0Y{;P[#duww;=w]3y#J;(+@QL)<_GRf2r2HbnO"9l*:(>rE$J>:L3r]:??U2xys
q!v=xb:Y5252F64@SgFY}u1s)3;yS(;[@Mx-:7)f
NVtMhIl2RWF1Q75DA>,D(2k+MC>gd>+;:D6TQ5(lHF+UQv$RnWei_:uA*y.$&vD_U$D)%W+P-S.xp(7jb%puBVc3uz^_*y3^6C^?pDZIFfyeJ_S7b41^Z>k)7L7%.%1?>Dr54Jf&I9
5IZ5fQ^GqSvc]2@6IwB';case"cs":return'&]^@)bWs6A9Bqo?$4sVN+/5TaR%Gw3[2*:=UJ$vUn-CQaY_NE"M6r&gM6Qk
:R4ou5++R9E;$e^]iax;k6DEmW:Cl5+7?sD`v</f`w3!+F:r^:^heMASJMfFe;K0jn5j<Z4+}G8uQqh*DvL&~b`.,Lx9HDI1!wZ)UstB)8H@qK
,vj|$$h9>JWJcZp0Zj2)C"KE*/BxS-A87XUjqovhb|)lJu94b{)iX@T5pMxe#3idpHIbz(u9T"VZ!?+xp.$;d}sgE$a>S"UBpi/$U)GxRsS3q.:rrrn#8i?"
NJ?KOi,vHNZ2;;M_%l(lex+A1<T6j6>iPG<I-+H<b-hsBs;.AN1,3Vs72dB_4W>1Q1Nwwf!Xo693Aw@*:E6RNh[CBwth+[Muue=`L
-)]dz+WaalnDzq4xQ:T`]7(28?w25^UQS5ojsR)draj[-?Pp(UV#.MW*lM<W.P/SKmKFeR#iG`$MLiiw"A-pmg-Hd*gdL=X[l2N2r
"X,19Gq4SR0ZPlnD%5K-m]ct=DqUUA.mxy<rh2#`t1@`56+J!Pc$LvtFw9;e53/=fJ<pDw]Af4S6%[D8jsAwR!.##Gqec(s/^/C&aYI)z*~7m^(Z|iZ=-[&xJOYD0#co}Vvx2#Xba1z+mDBBc&M=coP8{c<W=o/-3^L1yh,8;2>3vvL)?7W@x+XeD>d(H]]O.nc/MZ"Z]+Wg?3_kbQ)L((XV#vaQTKUp+>1.X!kb/o~tsaAs5PTb1R%G!]de
M:]=t{:ZeCNz-9,LawQ?9o>=4t0P<HgEt9W`L_G6rW4|]]]iCxj`v!4]&on$t!)PWtp*]m^WS,g(&.J6l%?3$#>]c!F*:x9zKdUKhBTvdp=_VDrnA(+FMFT5Txy/)C+So!78^H6N^+&(b;rL;K??aSr4*^+2WpXWJ>j&u;huwFiD>CXintVgaWqkeOHX5U-
.XaJUH0:f4UlGOt<estA=1O.q2PWxvht
VyKx<:ffeM+_.3$SXIeIGJK3P/2`F]ce1e_qOkn8,vydd)9p+/=sa1#$b)X#KBfth8(1e@|
a=%<g=,,R;f%^OZ
{n!a}4|=s@_Q3AHY*_%H=.o&#u^kPZDV{d@+#0ZGBF.#GZ~G3"
P}xz&iMKYQvE.k3cSE_2`5!/swP4$LG/1|D.Q>;R6j(v:K+kes&{(@qIlem^v5JY</[;YM#g<cY@pOazmdV^eUd/dQF8^asA$l;t6d6MiCWLnExmDGb|-C7PVii/;?ds>_f<e8THrH>B$<;Ob]o#p%f_CkYi*Q8p`15COw6g2QyXx{>V5?euZk4Aj^"*[1=,X?k:w:v^HCx)c`@|u1*(=(.zId%zCc:FT2*e0eS_s]s6*aV4QUH:6-cW+44<ts4oCvFFn#5qBGN;AVlTlrae.K#G+Ww<CIWp&
J?)4SvhQ&nY);F8AMs+UOB@:
|Qfq-fI]]4?mk?DQoG1<jiS`6U7!Tkh;X?%V:Xa>,ig"YcRF
po.<*d]3c2"W/3T!Rm;m+UDc^G$}g&ZpV?cP/m0h^:i}WPWh/Qygi+AxD2Yp);!&r*rJDy2&udTNA7$Us`
V+{^yc#HIktP[%[ICWP[1m<F=M%7/
UpO$KHYHQ$A"pX;7M:pR29Hh3)B4+C^=|-cJvj[Xc6HgOgH`U#H*Io:)qPt6N+<1=&-6a&f]-;-0S1Xekxh"]Ua_dtd#U0N&|c/(%/pG%7zRoS|*1N)wM8^eaq5)vEoO+oxT5!xXAsuyy;9x)S_gxa50CQ3co;z),eoqGv/qZ=+g~@NpFeDfx7n6vQ
9kODG]aarb.Xv(14V#qCCyS@`d]-KQik#?b/uQm*N>X,r
#y>z
dO*0J/[B1
+!-u5qAoKAmeZ2ih[-x)q)at7J`5fOy"lAWck+-nV"}o]!Dd.MG-}38Dprlt`8bZi@
*s,:=wD]K,!S$q%rk|)EO`/&38#:r"VAG)7!c-KjWF98V==&ox[ErS;(Y
r2HYE^e%Ebq@WQ#KVQeD:sgu.?j7sUMK=HeFJk"/v&6b@jOv,A.xd-BBcTGKc:BoO!/qy<?sM&`)<Q@FROIHWaJrvy5cWhLy:bKcMs)4.6-5N:+EiH/y`;V4$.Ie=Zy*N"+EP&-L97BkM}YC*^tK2s:?T=1Et?jXp$-bjZ]EqvT{
c#5L499(_#Y%-q*vY?k[5a=hC:!qm%ee`f)NZk_Xv;SxVWxN|Pj"qthUFvO:OX"3.-_1K05B.AaoZW.[KLOw>M>l7p)X>z)?@0kWlKW$E(R.?vGG#3eVto@=(yr<-SjM~0GZyh|5WsF`ExJcsE|;AUpmVO+dVu$EoF|,/AEMLH]AixeZ-_%#Rkq!,pvlb-Z0*1bo;q{R8*n+wF&fvT;/RtBS9Il8BWxW~L@e[J{R<^?Z!+RTYCJ/ZLCh6nOk<s1T|p#fbc`5W3$4TM@lIa]^cuox[6(sIZKo
DSS,r6x&E#1&XB^Dx&U8,[YX;)r
2RO1M%0F4.luUJRhRAq;_.2k^cgq^K.L
jizmT)RSy!=
EdQr6r;Z$Y(9?i]:{ALAkp}I"9CgbNYhAT(9&YFA@GXO55QW"Y<*@[!,I?Pxp
Qx`9t&eB:?%jJI`-i5`myS)hLG:NfZ90l1;3Xg7+|"&O0JncMi5R_qSM`2*ntHI[>v`C
#F>vIFd@t/8V.F"N,z_mBG$_az"d/W0#)bK*[=(bUQFZ!XNX4#,@qGf(`!BsMJd{p?7C!:=BIdppM1_
e!X{XtFK/E
o<N[
v7k6j~dD;HNj)yxs7U
mU$hiwoCW2IB$]t%kh0]gY>%DJ3v/J0g(Z-.wB7]yY{ke9Vhs,Q=]REQH415%7.>./fUF)%CiO+/n]Hg"@r1y5S@5I#?0wp,9/8xq>pXg.J=Z5]Ejla-mPq54-(G#T6UH?5E~SrY[`2+$%i
@_Xd~07;1L_nT$HUEFwl[6BCrXUrUFIfolX<Q
P%[yjY1
ZpnTYJep`9G28&-AJ)mm(:$@948c!pb_]AC*%IsPGB;@$;sxXHEMLfS9tDu9uS-E|E@Ej/Ej7L]i~dZ3tNF';case"da":return',Zu5@bP+>#?S,f{$1hkElsJ7#T,F1YBF`-,iIAow&

]Mj|o*L]J1v!RpQa^My07~TOfK&WFXod;H:v8iSyGypEugn=^1ZE9([4:*7nkW82.{D{BUx9e4-yZbC}IcR*cjwX"&tMGWEr(&Zp)lc]LS+J18ZRWwTk32KLrgsAw0nwi~+%PolJuC1WiJ%=x!"jFZ1`GpxcJtyU;=hmf@cbPS:hZYhyc%V^]<0oI$mA+[;Y
yP&u0#$Mzp<9{b>[l_YN
GZIPSH]U,LdXI*Z3gS8^bo_^_b;Hw0f.+}4;n|ABIR4pwZr,#}C}7H(v`[+`l.F^4vQ}dle9%f_uV:=9GzcI5v@Q]/Pb;Bp6v/GEn%C&T1b(_1q(9X[&@B10d+W^rI"?*-x*!;KE+PQtBhttA"*k/f+3*m^FI`2OScq!;^1x79mQ3"1GX$:pCq/imNf
TEi|#}4:
Su4uWILE=O%K:$`F;*Sk(dLA8L@1l=oFaP0KvA,S_#i*-jN9Bxn:15Y:ib@kPH|/}fZR{+6B&Kh/~_cJo4WKf%X(R
(XO?j&2]@7<!wQQyp5y`O_
y@/[qJBUm36[#Qw8czxBol9W"J6ZEy]KpXNN6RMXr=f5p]-u$xPjV(#ewOHs?rS!Rd]aECTt[1kRk1b80:.[;^#HIn13s.rR0JBVe*+`]VLT3fYcUsgX))vZ]ZCp6N3%:5c_+H`hB,Po7-/|dCad?3,^wcd.p.rR5U
`/nW?tU-d>"2!NmUJ*il<m1Nmp<ht
gS1;To&rU/9a<<w_p4K.&M}Qs9tWRCG(~0oHl1a;m$5-hye@Wm4)qW|UF5ZG}v82j(I*/#oE})r]$D>)h#+/._Dh,gyxOQ$4@_V(Vp]0##4oU.3Hz;$s}B38Sm($%FT5%wd&@3h!V^Y.Ym
Ac5sslbJ8vmkb-Yl6NhxFNv{BX$y(<MFi<CY..dH5|3#!sVuP_#e4k<^"u!;P
&]:2v%_=7_OU9c]vq`,ryqPu8,ffo`IT:"W#Z[L^c81.?td[-lhBdUgR7{riWK9w4Y6B*0KXpx)M"R$n6KL?P
5##~7@?TSCV!&u1V)-i#%#p14O?,L_"@c`g3n[Q:%+-.ee(Q>tB0fsy8M@yegj2lT,$L1;r$`lf>$W+1KcD%1Xb.3[v)#Nr:>"Y=!-uBFThN)@YuI[+]Ht^1MJexA_3t-uNY
rBQTHaJN;e-EAy4y{h&&LT3D+3Ti}6*(*R5=ZWxZSVc,&Ys%SKW>`-X?Z7l49_~bmS(.6CW/+
IF[(*lPy>K,mK%?aZwf0E^XmsROHVF|8O=xV<
&FB;Z.oy#:v^pwCbu
_L2,uanG$7C9{J:_=biCB*E4$we"LkU%44b@OlVRk[nw^tC1&4od6V0^$O^(fq`AYI=GYD):UGyt)%^!y0U#|U=I<<sow+#^-tgy"Iy6oZ3Ni,mGOqH3!:lavV{(g)neTk,Ppr_,5:IZn<t9#4P=Mv^:d.#[5/3y!8q`E,bX}14(-9DTJ9ZUdt8m-Pxpxnu#*o,
,5f1$P9kfIqVw$3osLATMFR/N.CgkE)P127A0TV({iiF)t=sU7xKT>^)N^_wwCtQR7$A?k=P?l&vFPFTX4Gl6XCK`QvNXuL7!^k"%Yvc4(Ev-E"ypd;uEUB?{yCP>EEJhDr^sv1P(+GXM(zvh@UT))+cqVhB7jEbFle-2?M2y63#0;Wtgw>ce?@,,t7&aOG1abcm7i21_VC@
r:=_Yd9NmCK19npcek&=:$(3;
FxJ~=b=E:<Y>`$cCu{<Q5MBD?Tu:n&HTc)@lpb?`Pz%LwCL&9jx3Fc$8Wxr7v:FbJs`2?
,5/jT,OemU]EeLq/a"hXx%9.uf[awvmX"+J,80C/Wt%O]vm:.+tfcw)wG]4G
yxNJX,J?MrZY9?e-J*,x-9o#[B,fyg4/D>:Ww!&=[jTM&DFn^mm-Cl"RmRdkif:S}RoQ"yA5Kd{PFDs/035iSn3hdx8yjd[aK^c4@O)bPK,n(0k,$=<(lp:x(8)58(mR&)Iw[u#gUN]Z"Ee<NAACl/sg.Ej8NJV34>_=d*$rG2:F$:I[q"+[*DOFs.pJf+XIf5fqXp}+Fe7JzvkhK=>tMPVx%iZ*{KHqzo?+dI
"V<qYyTmo}QEI0bc^Tt
"4=IRx-f,!5o0jYIY3rVoM&~S!f6I?viOp$2Y8ggQS/%%pUltxaD+cDoB.iq%c#./p=0)wmt7PO{5~pD_;H-uAikMF7$jyRPS(gsJ
E2[BhT^BQHcY52pJoS0}_L5-ZWDFp<
ki}KH<.$?%g[ZRGNxqL8Weh#@5T5D-+X?&>>-lXHj(6:#du>hacnRg|-(?~OInHik6cyk?W9qC$OR2zXlp8E]_&M`)9UOFujQG*MP48*qx^mfy~hk?YU1=.pD#1cN$;8Po#D;V~#o,^&"E1aP>xS@Qxmycnd/rll5&X[t.We2s3Yn?>x4Lh>$^{(}uL%m`-&U)k?+r?])M!XHI:*mxdC%';case"de":return',]^@iaPYx:$Xcj#*kj>*P@lDX1x!T.A.,"r.GV)S.M^RmGG]B#
R=#xS`+p6u?OiLY%#[I0a:n:hUS`(!<~rqBsXppGtU/N)JsSk7E8Y}>M9t=StP>^]jXw`A7*=WB0RIKCUjsf0jJr[D[Aj9g*!Bo>C6Uw^<1(,Q7=[*q8`1G8f0]ppdw[c^ljdfn7wDZV%nW&<.COnY8~7L.1]mC|?93"WM7HoJp[
TAyTT(})D,"NW;VN$v[ItbkR<y82iUEYPT!wxWq$3ZIIi9yx)P]@|<kpZd~grj
)Cu3g?5xv^b.Dm@$Cty$JE,b5|E#n@[@bd#Q<b/X/aM4lw13=He?mG[R4~XD-Iq[2;J,*-G8$_"HYU%"?0PD*X,oRCd^=as.:Ia~7JvmR0b>!3AF0<KJsTT`+Lr=t$3.t/G3)`PhwX3kKt1""a!at90!oL"mX_"_9}mh_GT@uolCiMFqMrP
p#538Vm~JF6C"25r+18D;y4?b7=xVil%[0
g/>6b[<H!+ye4I[;ZWLw)puW~eZ(7%M%R+H!v7yS!^v(B_j7bGrsC+T2$^Q-#Gfjd"obS!At$FX=$r9fei9q=<|.Ri9&%0XrPZ1W,EgjO7<9QM(K-e#@xsOH3&WmWDo$b+
mH>;Z!qW*)3%#q_Tbfgw3O0IhViu3H3.Puoo$4DU%&3cJ!HfLIM^:.0t8i2Unv5/CsmL.c%Jnc>``I%5Sx6="M8ik)1J]L-Y^)o)3N`n%41rs*s/EYy3WOSB9i!gl8RR!0[wF#7#Pwn<Cb0P8FgYYk);>8>ku1s)oNLWRdB.HmyS_a+R4XrQ_

K<=2|T-Qq(lUp))p-IiZp]Er9c"l(WBm
GRjWQ_H*4~9lvOd)*jlr&hvO]@RZ<1dGMCp!b/HjWdN>:oj]>^_oI,W
&I#f9;,H+Es|SM;3pvaAAXdu?G5>^*s#W3w1YvOm
Pc-X|I_9rxZn_3C2Cj(B5fL/rJSsKiE<kFWW{Y=QyS%
nVH*iq<0bDNGbgn^?[5f6RnvYOq=+QP%G0o^MHNS5RI<^gHRq0[E4auT1%@pWjwEAOIIP84;%L]WMFF[fJ#w^Uq#)r>$>qWNH
h]UVA"L9(l}K@S.@s1?/CtL]PG;wcmPr&M+g[KEF/2.x6J{^1>GCTW|?r4JcgI[>$wOlW4iLdm"x7pjkn]IVdw1<xf91_ppx`lOi/DJt6I5y}/^"PlM)
?+o-jC`D5P9uLI1#n)V-8;dZZBSt/3tl*e6pWKO~pZjnD-?N3k$p+$x6K0LD!D!.Z
)8/2P
!0]S_,z$BnoIf^DoQ1_/*&(M]V46o$HPq`XAM(GM.ZDG`B2!-CK2LXH(-}bHi`1EkfR83BFDXJ2
[`dr[:9sFn5g7/4}8^92/QcIB,91>]9"(BueGYW6W|x._
+2Jtq4Dq6?^KV1fXxa%8iPWOl25Vy$
t0~.*4d:u(-0%UnMF?e00I%7W4{pQ%U5%3!IyK8"1wBI)"Kbv@w.N?1^oSbPuaEu?..DZhiPHx&%tSX*]G{YT3snV6v*Mgk_L.s#Rii3}*~cAm.b^yQ&6K<R5uHpY0wn=Gk$o6Xi`rUuJEmvKeTCqTE_gJtLk3K0DR.D0vl8zn:+a5Trn&_@&`ZCb4=-[[(q,6`8zP[jO2LLEA6Cz]pDN*qr&/@l(`)AW@Q0QwV1k[$NF$A5#<Ejb8a.;4%u-p6n>
!_}s5A;!-[bs49aFFh9sF+:dh3)<3D~9:vG`ST6qR)nt(w";mDVZxEa%p0:Li,QpaNxS$(q]"q)h<73n:F<.x?w;+e5/<c/v$6o.?fs_1oadv]H;zUn&;WRXk($pj>f&]h~b&]sSr1)A0];
:9[IBH:F<U*86>tex&|j8GZZ+)I.gP^^LhbfC?|:m"V<mo*>*6TjjSeTJ*!pg^vA6*7t|OC,HUkHVW[+h7yyG<Yq|nK,Ko?4lYK[N,6<i2]D!kz@3B3*@;KlAn7"AtA9GKUf/YrPJFQtFJOIk12X*U-)(n,jeXoMsFC&#4[SPla]
b}MMEY,W/)f0G.)"l"GerX(K&HTX/dlROY6>AVhgUs#{4SRK$QN`Oxv9LD(^x/2`fp)@MTjg#AKC54Q:.b+jE{f;LzU{()1M+E1pa<"
f?NAQ97(-a0o&gb9(~*I47
voq:O8/rneY[ddEWD,%Iz1rtXJhGHY{oLVns[9>X{S?ea<^rP9-X_45dth~9Qv"CHX<g8,m@|hSG8?ja}/A%)SoKb>rV]]c5Y!s<MJ]XZhqv&jmmn;ij%"fGY(C?4KVy[3$?Tu+6teSVV"O-OMYU>SrQ:@i:9u5.T4~x%)[T?dxV`b0W085meHVF?cAXm&ym%.)cUJpTPwg:>ed18.W_r.c+{Z
N$9bm?;u59-]`OG)Q}E-=wP
gHlUpYVI@Upkb[nTFn6:(30H3/.b6d3~xqM,t+C9R9kd2E&-eqL3$/!M=i6-TA_t$pYD^Tx#8#7I0otES@t~>Pt~"xhf&kTT0wUfm5-ZD{xPZg3f8k9b2wfrJd*S-T2{%^W
sm
k5Ppkl4<lm1!GG)yN,mLL+r/p-C4q?[s^nv.x<g`d[F1&Z.b0Fn+}cp&~v;kf`PKA*c&oKF9r:Hr`_FBs%Ws2oG&.#
C}MkM{K_>*]n;dN4c_KEI@*~kaY1KQ
zGRhv!rT:.MvZ8aN)NNtYF{.E_]<p/Y`U=6%fdI)_#M&|F;(;-|!"y35.e]<|$#-+,e0b<|
9*2>9ZkA1!w!3m!@Ip&Y|@KXBLJlpLxTw>v)=PF^EQ-!Xji+u6Z1,Gl2vIVAp:IG?,o(SWxxfXG:bd7itCdP!=F1Zoq5S
LqBu&g%m"dDh6@h/%[#`,X+me
SZ~f---&XlDb6;8&Eq7o^..w[?/*aC`@Ctj<`H+qE8JZJQ{^*.cPid:XeuHo)';case"et":return'$s`@iaLWR:$iFVR#gN&WDpQTLR{HebG92%cF.=vRV(=G,TwY6c"witNu_y{;
KyV1S[>Ahl8?Cud9/YR9pgSBqVAqKy>{t:j#Bey2!?%T"a]YG[Sz.da8wW0}"p8^Bltw"AhVV*cg#(0Jb&QF#sA"mhtL#}4^LB>{eU4sVk__JXM[KSUsl(u(un"[d~F;[{Dh<[h_!Cliz!w|DCX*-ajwSN!|KF1+`=ci?4-"/$)C-0)cB"2tCrKJKoqS#,9tX{S#pbgy(g4rnTU)MS@3/ly5exolho1W>WU)"JSFcvSI-s05*6o:Xmh#2u@TJyC;bpH2C|32i)^U-MyAT3KFT04UU`ndtx_?G3nvezEfR<5C&6i+mc
D:Pg%uT1/e)m0>KQgVa=x"w
R[tJJ8ZfK4%5dB2l!/C3NLS:hs_hBG9lzo~YBvN[d$5.eev
bWM:QSv?Kw"(fQsN:h7kby]ym7Zdz#fJ;3DtEXu[%J#^lF:7y#g5SEgLFt<l>6GX`vrG0G:c1)$H,]qvbd}fEr<Lshf(Y*5--he9d2vjNihH$X<hwlqN/l&Pg(fG|0ux6EC@OTR
}^r.3S3;[?UAK=_(xVPQY8O8@Ia7>JfrC6P[cNABNWPRhaBO~ifHD5w;jK,=pfBpg*L,f5Yy#s&VK;G*jE_FVe("[qLrBo<4rM26v9d!]O>?xj9Moip6ROexr9-R/V.^6
B1[uaaVE)7}%M7gZC1`h1aBw]+vlMU$JX.$aIdPbtjeg4r_von;64I}N[g[+aH0gPiK"TFMB{XzE
2cjHt>LqW`stST!AxW/31LokXb_Hd7vd,}VQYK;@#?oWdld+b=YH.~%)Q%Pd;s7s5SWYOxH~i]hI+*E+]!.jY&%nIa;/,G>c2u8!0@J<PY>f*iYzjF%)!r<db80YIc`GJA1_.l%9KP2/hS<
6Xuc744+6;^j>rkA+Xb5E1)6a%y,`K.|G,0L,0)WU{lD0rF@RUN6hI;^e
#Oo0
nZFb]R*s[Xke.$DkNy
=:JMUgwF+;BI@xv9Q]$aT4;1pSc/#aZL:HuUaPqKm42"eYhmjh125=gnY00b!d!oARpA19u*NONrUl_C7F0w6KwVsKG(EY^WRTn!?"5?mUN~#r$|g{GCa)+8r:K$d8*HVx*4u?3&&uC!vq:;q`
S
^WnV>/+b,dL"hs~.ndls]dbk`i@GgcV/2ma<d<ce+k?SWBVSJ&1WqS?G
I+k9rM2,KslwpJL!!4bXsqWpp=M>[+aCC=Zz?^O*3~>J7ek`pQA^>{wn>Rf~wMjZ(iK!PsCo6Me)]T+b&([B$lCXH"sRqbd*V9N<+tQW]_<KCR<+^/=-h;y1njt/UM[.GuD|t9xqy@bT^Xv}Z2AOgRUXQMce]0iB[aiX*rWlZIH"NIvj);SR^g1z
9+w:rcjT3hi.L3Oev,Bw&g#Oj`]#7^VMN$dNE*BRdbX%
_W3#Z%-TE@3e=>/0A^v;jM/esTA~:xhR9h]@1~W{S6o2dGHb8="/XEq8Ir7x];!yrHfdC9BbB:b?UX>voc[r5>t#o~,+5Z4Hn!X,f*,{&x93DbGVD?3(ch;{E@/g1kql^-AE$VA~-;,jOHQC>0w{?[W!7^k
sVb,t&IbXJ$De~s0U)//c{o2j-`QO1PBs"EFqvLkCt6K&C0w[!s=)g-?3T,?ixk2^iJImKN{D#ux!3<L`XQb5vNs;Em+Ae-k$;Ik7WL[[?LNk`eLoFK]+adlUpDTZWs"IPijQu9M4D4_`:/TtV&oGt+hL3+mR"xk=;yWfFM4RWmUB(-Kc2#43(qLs]rzRrVG_}$nB%elVic/w|%:w,gmup4LXLCH;3@cn*5iDm_gr,b|O#D!DM$*
GOiQUR1wbv>-c]%;iX8?AG9VV>t,>
$y<)%yR>y;}7{oY1F=|,ZOC]FJ##@H&dw#$I7Av:4xo1WM^>O!sY/k]$d([PCdDUt:,5z;U8d#^yin<GW*!jGookk,SkrfKpt-3KUK0aV9kjKX8cej+*ZMAIn<j+7Tw$$';case"es":return'-]^@j6Lp-)R)nmk%fbZ.)5T<f$4F:#1CRCKA*%hnl:@Q/q*sx/-ue_r"aVN_SPt.LJu84.ET=weqY
`w]@e&/t)tnle]*JD]Z<sc/V]e+P,y~DCs<1"X?5B_}oUFB"/[t0G!-T7T@3[A{8+BEmbmfd3D(qh7d8)"1$B(c#&4OKKynI|R?W*+H5__%y7j^GkK#Z+W@LbQR_M,AstttGD@=[c+Ju%h0<D`M2w$(NOBqRQd!yQe(p_Y4FcIdz)J=6}jzEkbN4W`Hrg
zJa$BMb[.AXr%,b+0]+z$ln`U:wTotoUoomE~
<]^6)eZn!Qm3rBfq}+59iye%?qSF+qMl+9N<dTt4C<Ejk]3LK&]6D6m?:7!AHgJ"eP/nEL%Xok{;$$7sKp$;1y*NK-=N#[f$4xS$<M`n@=8D^K^*
48P[x)G;ooJ#7uv16U(%[9]I#-<v)u#{85yfJY[m+Lp--58}.frTVY85-7pUR"3#6Sn{o[$oo*y;6]lNZA$)J&<(7ruA/L("(=%Qcq
Rs=TO3!;VVH)YjNbjl@www&N:3U.eo,XWg>@f:QeYC7#r,xqi5!N3Y(5O;qm>Ggy$r{KeHJ3^w#iVJ^i!V}WF@w;8(6`@Np]L(esyboF/?HS^`hm?78rjC9wa4<>?l1npWJ&4)x29*I41/V&!@wuDs&k.$E3<`]L2K07u_mR&8"
WU4SFDQl6"/$pY[coXYiic%$T)Ex)biC#@CSFo_[}dfaCF*Idt?kI)492&8sWLLtU+Ob$Hy@dIwQR.c!l9Cj7_lIsC8]:UX:
0$SfUeNH^)-DxJ^3IfX,u<SmT@/"ilh%[]$)XVj67P$m`Nr|uFm+N`YC45H&(Gxh=Ah$c>NhnlfKZf#>ks?Vp>9w`faExEO<
go
2q$;an;j?E6K2p@$,eJE_*w"9;-G]i@1M09#rX!:)Vl8){_6NlHxNt({Y7[c%T!|Y9UWx#D5J7Z,6bZ^l&((;vFcc~lDB|%xJ$IDFlq)dU("
5_7_r&kI<4RxI_Sw-S&/bEuJ;K+4C/1cH0??9&f<fU<-cc!dy?>QHok;aCkKE0K2xB*7(8iV)fORI3wn(N+;0e[^%H
gV:?_sGIZ
<UaB!^DKZ,QJaQ$xjKex:AdJcux0XbgC#gqC@s,<70a.<g=*o#;yg59eN#e[jHx2>uAbhK(&]$^xC9:f3lcA(eeqSE0sOpKJ0sMd.B,a<EYY/19F-M-wfZ&Q=/Y&s*tBH,?EQa,W<A3~#4q.jqr=1SW&By,PZ+-sr?)S/4-$Vy5bxSL~v}+9WNpg,B;[P"(1j(u.*u#Pv$d-b|[19}E4TN%="223RB=+TSg(!^X/n=%|IQ2a!S2X/2h3M>#9Lp+gOZX`MtF8IVgRg2,@!4RN1>YH))3`npw2%5Ly&gWZYQgZ1Jg);o<)TYl(?9RCII9Uu.-!73(U3WkEqcJ@I!It9cj
aD]/bPb[79mZX{!Vd?sDN>l(4K5pU@Cxl,#},Yv<#(*iRcm:tFy
L#u1`1VEUdTI<8Piuoy#Y3%.K5bs!j%m(&m{W*5.T&?,:]$i^&7+$]AoRNP;%e7<Bse.TG)^6P#~CiD(>j_"^Ko5Ab.PU&yS/0k^jgN>$6%I`OQ.5fd(kn*,p`6mr2>^a`TnWucUEyq]PD<KtQHIWjWj`LrEt0dz8rl+pPO!FLm03%6;M/*j(PZbJ:d9>aX5
W[(0{mW&3G!r)RrI"$)qt6fL$G[i>Fgf)mVR%IUXO^MnwsH@;6-tUvdk>xjdwnHpi(EP7i8"1dIY_;R=RZ!WIf2.Gb;=_5DFNs+b|6B>9ox
%%.%%xTN3[iH,s.:00vKO8!F_Rkb`]!jk/}.z]V_{]$L>/Y`$;/!&r(LP6&]@T<ns>si(ucL@I$9;rzP0
=sy)|F]]kKYuR8e-XFiCtfXXOhjx4`(".nz,MSBvD5k!9JW:VGFEGY;?(Yd=V=ahYa,Dc,P&jljvUww=5(V6NAEki8F
~RR$^kL7-ud*]Hq<V[R#r%S-"7CXd]2/5y{Wb6D$Vn!EL$8%)r9uW*]ve5i+ACaR}HhC|p]%0LqNGw*/=G*aCeOGm2UNu*PrC8hsYFO7V4T]oRm.-,d:]cPQ0*]=AS
U8qON{UFMPSs
*z"uIGkQCsW?eKA/arfUs,8YQ8j(f.]-(k_FV0E9M7f/EM^9Cv+S"[h<jcoLV=$X$5?QVK!BE+a0$ZwhQ@erp51yu^EVcVae2iP$F[1sBmW=nrV`:L$*;]$23iE?C]+wgs^WLL"6/2-NY(=rb$(e<2a,5SN]SxwwRZM6|Z,4x*dF2*8CH>w,f]c1mZu3uvxe8WV*g^c(m)/@wD%.4VVYZ/Hc_fF7^Dh;tJhLhB"YS/sW(K6N6;+BjP>AAugP<V3
orvm6@nYU!f4U$FZvB8K1fj[~2O[;uE^1j5?.;?15"
TRR`2HfJs2.o]wTIklVfmeN=HA@W2t!N.Q.NDxZ
L$(4h%6Q:0YZP;pT!KP;;YUD&OmJOgHf%Wt|vc1OGvZTl;MR[J@]FP2S]a/|x"deC7gei
[`>-/r+rq]OLqQo4k:)$4;TYmE56(camKkU+AL5U]mJFF5LL]@ku`!n&Q=b(=~g3#n`PgWU%cJMT?sLM3*C)ovPn=c$:7nc{uKJ4Ft:,Sa[^=b>2rqvn@Y9-Gu?vGl!@25Kd!^jU0-R*1](d]+pXb=e]h<J6*no~,VW
H.OcJl*S8~OB`{x23VsGw,;^o:S:9KGjBbP5Rj4U
#T{VB5i-})
@FR{!cS;<Y^u4*1
A)I.Ab`v"n]XKl9Z%hs5Zic_y;RG#0K`t5!l
XdlloRi-_u+J-c11Tbo1|B^-3/bq
0Wq_,x>q[ERY(9QBh^=]Nh*[dDd126T,eW?G1ZV;v)d(';case"fr":return'!Zu@*6KZ+;hWLl@NA_90)"KB"UtBi:0d,N]bI>$4=D_$Q#iH|lKJ/4w("AsR&
2<}7z3TTF7?tq!5`Ma+H&q~6OXppGt;-f@z:LI1aK^U=#BXDDlKqDOnt]r:6"_ah%&4)oI/31G=nlqdoG?Ts,X&BHq}4@IP"^M)N.4bCQs|:
WEF[pvfo
N#MN|M$;O^J=0lW#|X./,g,cwKZ?vN8Gel.Bqi6HCpI9Qe4bo8%9:y(PK]]tM-:Di+mH3M>$g4wDyGp;ul~`A_a6m*"FuvkR,mDqPlj5
l,6zL]38B0k6C24LL=,r5XT`QLT"YP%uGg0p7`-;GFM6G~-4&7_94B?7BznR4T-
8PP
Wms^XHAua+;yP]))xr"Xj-DCEm7biVX[xzwSy?y-Jui<^XW/RIy%q?@D
:b1bGD
O}1p+8KmPy?,;B"7Vqa{aVr$qY/tt#Lq2=c_i9%pMUJK#}lPWt^z`]9*g3hf>@#5!Y%Hg|Bu,j[&IZ&e]A!)IC*(*-)^T%a1o{O+20kvM1EAWz&"0Zi^R!CpTP>t7Thuq2b<)Flnu
MDHb1Mb
UXp3X;;_dmc%0=oFV0F3X~dq"H<,HfnH_f33>Pmfy!sAxZ=ssl,G0qjr@.Wvf_Chc:cnJqUxBT?I]N,SWjNQ(iyzq{mB!KY8d0@]%t6-]Wlhw!"ywwri3AvFU<qL08@xmej.5|v]ZaN6&,RQyL[5eUI:ttt+PG/Jy/Pp?-PklX`]%;>z8:VtUAg]-c9T:#"cbaHXc}QpUU/:9rJ1R"mW)X.mil;]p]p^+zLkS&!QKYpiswL)jbR!6JvM:bYw;YHwc;idMiAbRXyLu?E::KYx[.qwy88J$jQvm_dK8T!H)6M?)_&iflL,&[7amkiBeQjhtYr]jA)l:IE$6aZ"CMCCp%s@RnCs$|clPF.[AV:B?P9<n&n!l=cHhqC^oYPrwuA|/r`z
,VX,z5]/57-],1(?~B/mbHI4SgDjldq]s!29pO%p7vG)`%sSF5(BbsFB[<9"#[O&F0|K0NiVi1y+YkYmUha*N9h^P_y"lx8h#.k3y<{=XP!h8X|QH<l2,K*)m0o%EcF,J"D$,?kHiBz*Z.Q#p$xthYe+o+pmfhbb}BWjbC^8{cT"NC!J%Ly-K]mVd.$&M5[-8OLs[`$-fM1H2PptWcyB*0P?[rF`2/I5XJEPO:<]WC]:h)H26]50.keZSBhMuc[`dUVH}n``x+r[(Og*U_W?D7h87c}nHS!@e()oSmze2#-q(WQYhxK$[qQ4OYsHBeMUim6Bmd-_X--V(gr>A,`QzAcFz>>r:dWT
B_!}#,K|hJv$2W2D[2%SQK:[-=]9g}Syi:>P]P)FDlj|WmbG;DQR2}01HY#[Vlb$oT6oe<?SZte)cx^|0#vqBF3faI-4s<Y%!4J2g`
C<nFYc-Hf(U?-Z)**]|4C?+4VCkc.B#[=aFbk$^qu
mVG+rYyVfbyBWmP1Kjaei/5Wmq.]1)idB&|Ov4%DQh*$?thKfii^k@gN2c&,z9R%c>k*rZo?Lu6u0TG;nqLc3a!x9<_r_@T5<>C&.Um09s>#km%s^=t?xcmoU9w@Vr"kWx(pfV3s!G2G9lSLi<9>v^<W]q.#fcA@o^`QqTwtl9z<,1]9?>`&#(oB?Q>I0+snNunC*u105Yta+ks-99aRq&I8zv*JX^G)4RQ_/IP:a=eCzZ_2uN43)TPqi.QNT
(7jyD[4qlpA?_r?RVwc="<jNZe,cuAsocPt*--owc3]w&D3oU8*:QjQ,!2mONj|L^KzdzCX;d4GPVLi==6&8.KM6Aqd?#GRYki&L0=;mHI{dAz(P|33Jr/AJ<9Zj`^-27f[R.$$oK.tR;1XsAuCKi
J0ivla(`RIBqn-RJ,XE+$vE;t>aE"O^Jei&&|VL%QYm#DNwgFh3iOot94>@J3UEq/
4w5wtPDaS^n[5Q5U#g*jNJd(
QWPv$TS!BrG"Jzv5s:o9U!F/80%JKD@d7jq&Z<!%9.!VL<jGla7BU<Jdv62?Xb3urk[gpw:X*_%>tZE?9N)*$HepNJR:6
)+.j5NSnGmoev"v$.Wa?g66k15ng2P2{,h1x4!f@V)*f]PO{RE*AW2xxqQ7m3onM>v0QcOjb9b"lcpp#yVQB7bfA$Rck"`Gqc?+6sUCo].R&eJM|FKJ;$C)n@f3zVs(4dVJ~)_.J`9s5FimQC-r3_js,KTK#0FLD+JXKB:rCj`F937egaPm(ED:c)T_8eU-Pr.)xP4,j]3.~gnj"bEZA*b"d2EZBE2#./|-/4mvH)]]d2{&u7:%ov*&Ul?HeSKQU:0QjA"+.O6Y,`*M~:**-<5ee!QT)KdU}+kTlK@&Jj<VBNXsa)=aCNbA5(y2,sRk1%tO6I^>}88Yhbp-KHlx8$ijodm<Q,>#_!^pKtnRY!LBUBkN5Xlw8pA]lum_G1>5~RTe6[!vJ5NUq_yr|&WJJ
e4
Fj-R2bcrCyJDkedvHz<GYdAnos[anhB$`SVg#V>t)yW^FwAqO$?/`Ia^?)Y6%
W_D~A9]<ZW4PF$l@rD${MTL!;Ueh,!#:1KVpJeDhJY`2yR:et}2$e4r>XA;X8`72DjmA;;+s@Wb1l2?.6H
ol5Og%O-h@eGZpU+T2vT/5r3sFqdK?__Q`O_5k5?3:L3!.G@+Q*iK*mOl&Q^TF0oqJ|I
q(2#37J5M^A1Pw.(FZtyhM9Cm$
&Kq
}++]By^>#cJ<leW[t&[[}Qt2"L+3D>^^]2@)TIn64,++)/L81J<M9bAR@7W(60J=BLP;iw8&>e;pZB|$#r[H4*,xWK}e]L[I#L3mUk?$;("S90;CZ$d3s+kT.awKx)&OpgU91-B^&m*,lIH(>t0[/D@nh7H8I^Cv>A.9_kUHAO(U6**-4>Lv~QE2A9#Y#!1';case"gl":return'#Zu@B6L+>.@`sfw"S!QF&b}DCi_ECs-XDWB3f.NICF:ExN3^.!
IE*ay77t!_MTN.&ItK?hvgM[vs=}V(Va%$gic7QsSZFhv[L;
mwPS}!L_|tN1VM@"/FWOgl&N_=[*4)nU_LS:e`yQNI
b)cfFn#~Am4LG1C&r>:5o43RbEMt]u9qliQ;,!l>$K`%Xt4"99D1_M*6tdLA>AOS%F52s2`f!:L:j#xNZ/bgVz,tf~"G!wR1w8nmrL?<,mW$LJ[c7DLqJz*1PIvFi9sR@(o,:gxp;tc+SQ90Jlw@mdE~oW6@!te:)q
O!q1K=I1vQF?_9_WNv}#}^K=D6Hum1Jr`S`4oBnMMXtfI74?JKPod_b<Oi:oC0E*U%$I<#(nXx5uzl@Ick9keYU-Ci_C{;$G~R7</kOWtN!nzYC9VSp
rjBxY`ST#7A788Ei#9UJ
5SKu(mNes.qt;aP<ZKxd=M
Q7Pt/KPds%MnffSMPm~HC>q6mX?]V*Y"d*A5b(@bBtbI5eu;ZQUk!.A>R<?ZAAiIG3"dDB#dCXDZA^aAq7:?Fd_8/rR/9/Hx8d8SAceYZKcVn.0xp2#:aM_.c5I+W+9l&/IgUO0i&r5Zji0opEbw|&>?rwR%ta2"<3A/CCoq*63KoqyxFCAt=<0rE_]jGl%bvsV:],31HJ@Gf,o4C
#;+;2.)<Ou`%wdSIn`=FP#ibVg^jtPJo_IPyLaE*?n^,.]28+u;1M)5QbUSR2lC)
f?eF6j(i/9HU2`*<`d>t,z-)Hu?Q5@Vz
u>n9Gr[^g5=[-94Rn!Fl*I_^$5gjaja^@q.V[6o!yhByM!VV@3B0.!,^vZ<)R]oWg7ay<*"(g<tp28kC*])sLa^0wgfLv5vdAH5SZCMgdwZ2&V>^[cwP~+!Y%"g>;<dYqc+JNjL*K<ctE#D>5,*z#9<y4qS&,>QD09kG_rA0=)2"f9.+PqlQhFUE/*D>q
GZ6^ZgO9.,1?5BF)q;D1QeUFR]e6<[`<WIF*LDVpN"c[>@g3bAS^i/>$4jLY;.hc"%`T7#UA,=
-Vut+9@VbArBYiL.nB!w"tcU=pP.)xTzH,Z9v5F`x8vy^hAGi{lQFvF):ir^#)ku,=v<_U^,xC(sML(g-d3Cm;[V3-J}M4>,X$QTEEP."4z"iFNRfxLYCg8+t@Kf&%_xL11>%h;(0YtA@n>PyjbnGQXUL{z!U9N{.r,D:JJ-pjn~.mtGQn_C)hDgi?<PRMSJOcaMXqt_5[)("Zl4EY]dCnKFYB$8oR`Fi{ByF!Q[QaWRG}0*R>aRp51+pkZqC~8H<ed<YGNk*2w
`=e1yj>jF)x/9u_AvP0Ztu8gMLl8t_jJDS[8m/Pf`LMu>#UwlcMM-y/=pL/@UW`=YIcd"Gke.`#lu70b:G>#5w
p-y
K^*;B31Y};K/0:6_.70AYH(X&l+
HaSNZD<L%n#SlA9SCKpccb$-RQncq^Gm:Bn,ZqM2.=&#|015S`{5T
?#2mnD!.e9{W4;KY(hLtG*P_nghv@R]
WevwtDyczIfV1]lF/3";92jY,o^6}Ou8mAo+jw5&89P`qvaX*S.%pFyoV"Us~oPR=6QgDY?X%"@geJA>{<.6rH9kErp%xBiC:#/?T1?V*&EF^Tc%>dTIxPG]O`o;kDb[~xp)2Z_iS&Q
"`8@{pIgFjA.K1UK%XbuT*Emi*,n)NWbIxU#p5@wj!&n2i<kVw^7@X?B[s4?H_M9x7h*/x_D
?Ec$-::|C=0h&ac
Mo*=ITiYLplx!m+ROZJ14+$
>{4pz!*#$}BPf1<AuZ&~!soAi8&HG"?mVB]]B0f=k90bV/Cm3z*e
GuBG,DY!/90-gD;+@Z_YiA7Q)<`f-L{9VBm(ai)L@HWk#j--^JI$jhcrl`nU]JPJ
/Wgswd2@ar_$HKFT8;Rax"`/mbk(25<o_m%9j$
_>y
1Ty6vJ}<Vd>-W?771v
gelrWvOC$.*=1@BgGg;}W$BL]ON3O.a"c:3Kx.;MV)dVr)N17v-zx}d;aOD`I`=Cl@o,W/]ULsK^wTP3.Ctno$Iy
cu
h*l/BFQ,TE*k!9p"p,r]7;9c@;nd77B~Ap+PGjpfkW=|dI?/j77Z%J*
.t-DA#p4lfj>nAhh;H4}_`5JaZY3pYIc?Ae&41>bm^[7in$W,GQhXF
NW-Swr-i:Q|UXJf@@E1&2C|*dMwrr
m
;B|1jJe3~0g0EcuOSwRD23N8z/[k?5Ju=y1X=uz*U)5ITSG`6Nod+2vF!CH9[f;(BR*tCS>w=w,jRMS%N_C:QqB;p$}Ct:,BkDml@^eHdt)?j!;#Y7w0,J-gv5]0U53R:FzHM/NTRP6@r?JgB"f6bNYM!D|Ma`..X^MYMY;fc@u$N&s?O]oZxY,-+]FA=^9Uh
`+=&,"gP_uQbpXMO?r[5J@3?M#9b@+nPXw/:lNGHIhp*^4X@]-t#-6caib3d{L"
q8xxO39Yq+h^]4hLNGW#*
5?mwEJw
^3ik7Ay#NvYev_/J
-(@Y`@"tUDUpksZHTqXK*s+"Edo]F>byndB9s&odYDBpUKgfFiAo0D<ibt=-pD7eX>j:3)_YtHZof{r6IA
sLL
B]
=FWAX&.
%#D/gJRAr#eS;O3z_^,d7.Cg"?G`5!T<>"O8bc,JqR=O@8xNmxG9utBb)~bR_4#t^Y,+_ro)&F2W(q,UARou+Mhhm"v^u7T7gp<F@g;sA[2B>1R&8HFA#WVz,~mfv6<,q~:`wL!JPuy;0+m3w$8tT?-g`5,"iQlM.mSAaMoc0+d}s7I;2Wi|phr?O<Q"?DOeetp*P17!7m!;3XTsey!%8DQJ)()6LB2a="iU';case"hr":return'-]^5i6PA@?THCSg">-#5S))E)eC6f1enoH+++i;:OAjr&)+:o;7N)v^1$sM=P.DDrx[tK6<j>R
qsS4Qu[5S}>2SSKyw?P@"Xv{nlXoFg3lw7EwL&TwnP!nW*:Y`PEUEBbQ:io|,o[8sL@Wn}YNmq,lriyn6,nOq<v}0+<V&mSvL/V5^y7~Zh21=oHU4?sTWM@xB:Vuf7[EJa3<
62??J0QK4<1"aKI*b@mbO?xsjk2)9,)Wp][Y.t_%L
K.pj7UwnZ/2^]c,T}POfyTFyM/
xhH}osRQhWlTqtBSlJ,4lFuyK`N8]KZp!3Buao/^:l=pHM]<jg@~Fm=nR6go:/9MhBQ7]*T{/`SS<shu2qVzP!+LG2icGw$
6zspN4h%hRqUoxvs&hj*kU5|cdq@h_T8XvNU=cq6lL>.dRu
TgV-beL/1~=m=zu[*M1tf$Ta(UqOleqcSO5V##XbTYc#$fQcvlr2B:oUV,*}Vfj20;T
le!>g#Btxf8Y,?PNv=d]9!<=[7l<mKx8MW@-nG,X:%Ut*;=,Ube2L[gwejd57kJ8Mqh4>@>tN9v_[4_{FP^CfhpXW&<N(Kee,?v_J[.p?IKyS1[770.7g1JbX5lO1BP3/N5k[;xYwwHBt(@Z?vo^gBUQ]1_o#-)_hFL/u[3vA
s*+^W3+W(R0wQ
xxeV`?61Jr*"uQw9,yRCBp`<%Z"[EUk&C>>Q`&9!!07g#@qV(%^CxO.F_:F
$yEpWHOI>6D/kcQ@CKsdp+pgv~Go%G#(<R?k*tjN@rPp,fUb!A?3ym,@g_D^:rk]6-R^>|bN&Q?Sv![^(nWj#hj84]<Q0T:HcZ2IkZZYPqtC2ktuqzAg.!"tISM/(,up2+"
M
Q%kGq17#J8y(/0c:7qihQyZlEEh
.b++;GcfT).B
ElA0D="Nn97"K_(aYRF+v>u4IbP-P$ch{ujW(jZ";W@^[N#4eTU3DiQ/>nGZC
euvpQ@_`RicJ`k&w
CMFQv
c!MZ<7Z9A*3t=COnK&I|u*.8jzE53Ax%uXZDE^fxV#)o
IslYfACW[lwIEQL*L4lBbKZx02
"[]9]|fWmn&7*E-3S_30lH9H"k>znMKIn;DN$=gO"PPgqXfQ&y#>xM3@!W_C?9GRX!,G108Y&
%31Z#~d*;>L@0G<XMM:YEdoj5$3rP!x1[GgprfC&a9esgryntU$>[tgVnD`4a_+*b:^YaIM7ditPy7nMvFL%n&m(V6m!gtf4-E7z20:C:7>:p+a:Rv7v]ldsJFhL()<;=)_uq)vX7vr
dS;1eaDS2[<>@"*9qhys34fr4R933U:g)BC,oO_!x<m;$P.w
z?UoA&J&1a
uf5[)JmxAr%q_:Q(l-RMMc"6
OQNU|g8fKvHw|3qp8ADyivAH&6ZW~xz7T9[%fHqg(e@D1C{]As#lSeETPa[-FIa[n#>,{:$/K1xOYNsN[F^aurD!=T@YILt?V=MGb=7G0i7;G0n!5"0
]s;N=KLFTgq<U"x;Ide1jwRGFKAJ!OGTPNnn:^3dg2F&,V}dxZ|pL<?U
.k9Maa"-M|+M!]tp,mw-3TIOHWCC`lh9#KVOa9H7_2Vf7rN<vy*nI"Byo3`np]N<(":Lj[G~QB+fUs,w&Yj>g#4)?J=oM+,I"awD;)d30]Ma]}s2=6n"W>g6/^D@5phvov;Tr4cM-|*84rV:)O!P7gdfR--i8
d)w=W[dCmK(O=lqd8!Mp5[]f[&sjYPg9WeT5mzN`P-9oKn-,M;r78GBAd/Hi6dy{dMCxY3v,b@-0w[]*==O:-`WkfNKd)&nW1P!1;E^IreF]e!Fj5QULB%BW7cdQfI?f[X3-#lr@nC0
TZ*cJeAK>vG*8Ok%PASorXsRw`-8sTT8!@FT9~.39VGs9Al[xkTF@7j~(x-*IfW0YMj*HYL_5nLowMpU:1g:`>_TQPFa3JI,9Fx33).3cXtplL3eU3oz3"u^Oe&Y)#Zjx_>y[@AkflUtpa4IkxKnKw!fAN@Ja^q4t7ggnQ:Hcn0FqaDco5?&]!=XJ|8`+uT}r]Jp@m
Ii4s2y<V&x9#4%HDA%+Pu9L.{R=Z^T<WN!+?,LhL*KUL|/D]7&G]^dt]AXe=g3[8FQ6)>?tU/:;Ra;#ljhpC=8@Z%((E]#Jc2<fHVXclU?cS7B3f-T`nck
xXgE^Xv5VIv`*=t?hBSB)MV*v8%|P~3aAHeBxU>lpbTkTqbw6WocNZu?S
x[1-=(hNxoS?[dAI*bv0Hz0ey`M;cxJ~"f3Z8kx$!aH/?[SkV:,+W&!]ri/D(?US-hL51he[YHTcu8i/@aS!(HdJwT-?0Kj?*u,m[!T]K"0
azG9eaJgE&JPTBO:>N[7PWpPmueE^l:vp.gB&&O~v>L.A,WE[s+0KAn%BtuiYi(|Ns$PL*OXf4P1.s+OJl1G?D,DH?.)3}U?lJeWo9<uvM[xJ6VJH#q9)f9."V4U7t
Cgvl8>`GN0st?
zGXO^gP*@Ix)/+GL`(Zi;Pl^gL0
E-GFr^(MqWjybV]n`oV1zt*

l<wc%|JV[Y*kC3q8H.(`.5l6.qRpU]M8`Vp5gMur..3?DEEqQ-bi;Nss+a&!=v_T)
f(
uxSavO(4;)OH]WQfXSUXY/@EJ[y-#Y}6W7/a]U2n8]<iC%,1qBS@<s(6CI-$}J(!|uX
TRgV3@8`5:/__#$"?0K!QR/
glbOvTZ%<1a.#h#eckNUmW#O}eoMHm+,
e[1$3*4n,np
pYF^N<$1f&*nc]f-?FGX+jNKu}E@rx;(ZT,q5o-9:t1-wiQnDvWh"O.O`s#<Z,RegB@F)hQ))F(#BKo1B6;%$%.hv[B&N6
WnTt?`1.(&-vJ`[Eq
K`)P=82k
L,+UF5(`>S+sVV^_nWr,I
ViI+OtY-y/0*9h.8+U&0tH;`+f7.x!""';case"it":return'#]^5haLZ;#=l/lT%Cg)ZL825kS]NsO)eaCJK57eV[A_B#w15JxwAoA^YQtMCz,.LK;2//3#-qn_l{!6kH
]MBU+C4A~DIn-&,l?Y9b"r>>6^|SU*0$P5R$25oJwL,pu
<GI96>cv&Y^"o*Iq"fl-_gXRkSZX8=]w7/<n&H$^dP!jy7Ec>P9vH,~eSeY(310j1&i6XR[CLwwu=2K^-4]Il<NRCk4m3b*/C2TVm8y_pR6r94d3wVdfKxP+gRIB6mj5*Ovv?vo4tNB?{i$qCbjD?Y5`EV1,PU^`*A+(3Yo0w.8<{-%N+s9NWsl>r[g2Cn)Y9bVJhy][aq3jl)13&=BO+%yh[9X<bmO5[dd<h9&$W[os=`2J3>J9C=N"26waDGIbVmY^0eTsr#s5vI;pfQFe}"o:yj9M]Q[9ER}i
^2vhnb89V_5iL&B!eA^cayK|VJ_[u^:ak3P4S.cMLUQG?r>|1bOZ*w,/yUrT4GI"AlB5N27+RnB3?./cszy<0_JT%o4r@$Nkm8)VTg
u#{Kkb,RMQQ76vk00wS4A0df*iC/g1Q+DJ8S)?YRTo&]Oz%/L&M^U;9p_k7vz?kOvDx*HSe>v[8VU
Dt4hv(fA".DG&O
`cK9Zpxl>dj|2sZRE1CVk)U~*O(DC>OBGE(yif@T<#rph;*&V1ExoX,<:T$Enggw*J@e7>8KYS8|z#ctMDICT
-R`<t}Xa28+wb!YU:k9gI&9*!agGY{g2K{p7GkZPDg<.;ix0nr:s1hSo((y$tlr"bkh.2Kkw,BJW^^K$3U:g>;M?m)[#S$e[OmMOSvmUFn5z:1CtOhk%>`M^TElr;kGk+;9ovh37R)Y^!JL)ZO;xFVlGSX;l(RaqD6:qg~B>gO<Ho>6#-^w{-O#_Sy4IJ>so/!:m_E@-ZFHJi:JsP^>$H1L;E+d4)}dYiG,0JXa"lK^KMdOY02`jbTT!^8edVEo$u,-r`k<3V-0Scx=d^iSQ^"nmRvnVAL<SXd%{;q;R%J?PZnF%o94{NcjdfO^rVy`[L[mnQIfny!*&5=9?=|1kIfL^=#6/jTGl-4:ERR8C&.[WC(Y~&b>/P>I%W;tgdHhs^yC>k)]JJNa+]<vA8HmW2z2WXy9EX_5y<mOMi~"A]8S.(STK#>dx(#vA$PpqfHn]Sph>3[KVZ?nxQ/&DyZ-$Y!XrW/-
p;DHLF939-3{;!nGbo
C=e/Tk:^{_LYD,_rD"fE{tf+-b|6kZ8]Row3c4+YXiENcA)RV>"O;2sVbh)dHFIF|.2-/qD3=u{M;a9gOy"3DW%/850.37mErRrluHEr#GVSCN7$kMYv.hkfb.SH}Q,jw,T6xF8+7!Li0jGX5HZ.(=d$8=(9novSh9a*)Y(Gx)
6bu>ONY63GsWVF1qA_9}rgL)7ccC@2XE#*lQ
TZ9qiOsIw.^Z=_JG^*]4oxBBVQ2>WbeKBK5QA[&
]!%kF7P)8b"qW!kAfn6yK"@i<2Sk1N`
Xu@3"k+u2%1uR1!I].N>gVU.%?z&DJ#r0"m1_!KDQrdxnSBJ5!,gcU+W1^V;rJoI5V_KgK%Ti>-5#ulv0udN%0;D`j`BWb5]G:6k4F
J|5xM`t0J$JpnU]3?j8s#=T`jqc;4"JZ#_SI(*?~rC"<VXo~0_)-YzPc1GN?)a3=B9r#N:,KUR)n^G8f,ztPdt!fN5VELBa%nFgc%6r-y%.<UhOQUJP"lFnY]C[ir_t=`GU@FuoI1^V+wz]c40!`O.$u`w?@Cpn+&Pcj62W}4V<LhA60=PJHcY3S_"2h,Ryb^r)i^3Xc#`l9%z0R=1ICT$L2D,FaqK,<Y/$K59Dn>y`:S.J>Qi
9_98(lnMYN$!(iC"_2[REd|nsh(("tv)D<Y*,O"k
7xy*6QJO5`AYpIKmYRiL=>Mem$(J7Ft-1n1?P%/jZOakSG8g??gIb[2ROP?N)<b|"doopE^=3IubF7-xZ9?R)7C4]%P+p|],]X>kAJ>FF.bUt.<__YpJUmYo?CR5
,K{O%PqvVN,8N.~U
him2-{aS_r-!gx@h"HHcGtsD:[<brX9Xh
Uq:TXNBqY0^Pam8J%
aU"fD8j/)Ebown<5ZfFy`OH)i5j1/dcyGi==-c9[uT:1aa/><<s#&2$le."nGraW89SI[7dfdV$;(jPuOt?YE7xV.8RbP"mcA*u@_iF3ZC%nELc4BBKYh:(B0"_P0rp!
UUe,ZOIUq1o*"nq1TvQYYKs9#-QfgFCkI?/nK:k5FbeI>WADTVeW$a2@fB%R+v>Xa`G-W3[/i^kd5?hShYKce1[gf`x*J*]l!b8Ogo%mn%=:i
s1B+!QynZ$q;(WD>Sdv4jYHD&aH_Juq;<m3:awww=@2v$E-(o(9FNlJUEXwESZQQEWNj<YQ:"xpIH,GtMLj[,7pjqy}Bov7QNm!%@
k=N9^fGG+
N-N(v`HR7b??0(3;..2G<A_0+(
S}L{ZK<l:o$ab`U3IK*%_;t{+2K6
!ClUh7hg]wKr%@Hff3|F1n%dF';case"lv":return'.s`@)g~Z+;h%vtZCKp0:5y!`/0p0]@Wi+22_ZDI!TOy@>k@4+,j!J"kg5AsErUY@[u-xvITPd%T;p#b7I<C9(HjLG(3i>Xa!|B.<6n4UE!GK,AoM@i&K4AS8Pe`1qmcH$M7D6n
Qh_Wg[qKm-FD@rgFuyB~f
sYFOA?A8;n;BPR>~@0b
0%>-H%;_qFG|G3=Q&rWTVy#O?/#$T>@K55EzRA,)59v]m?N:3%u0E/ZdEY,lxHm2tGtU04nK3iyay%V&L}`tI~6Vu1n$m|-RB]*QxLl/nIia=A[)b(>~cbHSOsm/S@EG90YuO{I~-jGAm}ulRH1meK#RRQn6IOuqt.hv1~lWvG?uJ;sU"/cv,;#1u&^WuV.]I2]aur"+E[V:uNZf_$OrrBPXrzyb40)NF^/nI.7E037~sgnQX6.7f1dXXf4&;?]]FHFzqF.O.6?m
s?pxg"8hJ
WCPWw#7q,>%6rxZ6V>j
YW`/18VBRXl2RwI.E_Sn/nU
RmVp@5B<Z*#Tz0S*H0~?FFy`+mt*RNit|
$ij"/ONe!XvB$JX%edygygGF73ht5wp5XhlcX:}F~#}ImS~-#KUJ%R5hu1n4NL!beQNUGyNJ)R$(DgBZ_O?JWmAOR#pMZy4^n>Vex2sIm*9u?3CvGFTa`O{1uu_ntsnB$&f_J(9&i7b8Xtw^[#K#eczQBncjQg1a0Nz[nHYgUSIG[
~&On,l]fK^DnSkU6$Zu]"I,e2*$OwJ%M~-nIRgu6Mo9X`4gI.V;rtJ8#*x~h/3FQ^#DlNpPs!#Gf,WZECnc24V<XU8AB
sg!p_!ts*%=64qRY3OanDa;H-q4B8fvr>
E5fLtq=QD:AoW(nb<htz[o8;tXY`"1=Qw5`qfCInBxl2asaYq
9TUI33dRU+bOIAyr`jbt/a#j)BOnc}EuB"yVfM>]s4_4pb`^?yU%3yxwhVNsrx$~#[c_TN&/rjAiP$s`oDFPOn,KVxhf_xQ.n^KJ=eYDPd[;y8dsXp](Y;.B)Ed"BqBwH=?U8Epu<@E~"JN1e$3AT~L,83g"kI#u*#L3go0>CWl5[t`+D#":(4d,A$gk$w@MK]pr5aKgnpRxMZ7<N*2"gu@p3*8nh3tk0WS8M|m~PD^1V5h}-5U`$Js7y3KqA]wDg%Q,0MDM:<_3qk11M$5RjQV^9Q:^52Y[=4
fdeUpZh+CIgOQVKC(CuYsjSN1XO$.8
t(?/5[hnq/ttm/ICGz],h`0-Br$|$]%WF_Vj)UdCXY>O*B.GPo@*g"#.0mS`yY!Rj-;/`H3jI!or&mVjU*.FUk$k`^4@39C%i#Ep,^_jABUD<uE*Tv6ia~>3E("}50aE_
)n>oUo:}krTO4TOjS<0
POVPQP[z7G,bTvOdU0E`)"5?d|N5@yB}X<:5b-^YL$oK`X?L@DG|kLAClCd/1RS=h_=s]qH#>^w##uu@KCtoBfFOyJX1.e>$
w>{njL(aE0@B|^(+^nQn%JU(6`1bo*BTu8gJ:q@Q]<N#
J>DS!Yv9"DsuH)]9M+h>Ptt,h@z&5jy.`1v6ng^XNm[.v^F[)
2(tW><n|Zd&ra+9>.x978y<;eR
gI0JBhHE;x.e
Lj/qX9P01][K1xMe5iF{&W9Jl?evw#I%uuUc>_$W9>v3%g/bO4I<%.&Urh0j1Ge[S?"0ePyAv]sACfVVukW&ZVN.<)_&
0KxOH:j-YhW%?#"NK]jjOcZ.KRSYq5@j@LdcChC*s(w(wUv&`-4q40#e%x!t="g<
e(,#vH"qMj-X^dB*Y79eRlvd^mg0<MX8]wv*s)w^$K>JmVS^.H[>rrfe?EyJ$JT`]$^*VI0
WF4
veb4F
FuB~c3;~C:=yJr8s;-/D.ANQ<xx;6UA(Mj,{^*2EP+qEe6A;)$,z#UU{Jv?%Ix%=[l&S*^+l<Pa&qZwJhiqKouvni/)#Oh#CmY0YY-;.HDOR5s>H^~[$_A!vV!P(L3u^Q6dYFS(!XdW;0>PHo?q[S22qym@Jtb`{^H.Q++&j&J5iO+HT^(yR?13w/*aXjvQQFl(+<pv#Wr`>>U9>tp$VQ/UuHvE;3&nY_a,mwMuF#QtT)jT{Vt]NpV6;t0#ppJGDkzmkP~d,ZG6ECMXj`Crq1P<GFL1MTqPx6tT]
{TA(/L8/`6GX3/AfWr+]Z6O
3;Bz#(^Afi.rGsc9K)%!|:Y:}rT?%1PIm!`$S3;W2"8-?!kyc0<HD]Bs=(XgNe@QfeE
Ahe^Xt,O31Yuu]3$s@o&rnlXz2mVMrQ
CI*EH4i
B6y&Bmq2e9PBI)(!.`jf/HrS+naf)G)&%.
4$?)Wv:fN?${oB4%W5tqSF/:Q]v/aoIc0OEAn~Q/XwTEND4xNR
KWxr=dV$jN/bLHft~2VqN;RXi?n@HFGI#%fK(9)D61fsiN}vWG6B2T+qs"%E!Vp0?g1*{kXFecAmqRfOo5=@[`l73$p<9$CQPCTM.8@wN@@1<+2y(7NSd_I##fzI/)vN!5h6zYUGu[>b9?b83kTX{
fPr_(0/:;t*8.tms{$pq.,%#v[4h[N&';case"lt":return'$s`*obOZ+#B4kid"*iW?PLpY>`,m)(+*4cJ9,PH;RGr.FaaVmMClFo&4Z#:gLOhg3M5=KiToc>OJmaT(
j*CZ
lG|wtut[EL]39fF?|?_R_rHwNvCbfaq&T3}GgWCs5$Ia5SUt@7J?A*wr2`_[hUtJxUAbg:SU/W&EK</#rRW6,?QP5`RnS(Cn#^3DydhhyfOXH
H_DBONOoh#?u;D
@uvJ+xv#k:rDUblftWuV75ePKE5$:D)xq31j9PBxmFI%P<!Grh,M
wGY,eI_Z<E`0{1,2,7rg62;G8AL`_MT*x%82{ap`<t.vNKz6p6W4BFits7z5vrHj9f^as<=o|[|5Yd%:`!SHF%y9*7JGZtusz]^W?I.Q@/Y$iy8w^=4#_TdC#L-qothS"MHm-!Q(SiX&BXHLd^BvFb6gSP)CPx^lc0UVH]?)[@ZmB^bPz*7)]<u>xx`)ciY,eaE;0OE]8C5v]Mn`IA4doT~&x!|3?-3FpJQE<S:IyS}L{MV/$tE9B5W_QF3LCJp/g[ZHnwHY?S=%ur!(UCdhAxE)sU|p-IY-nDq$o!$TGq{n{<McE1irF2Sh=X(IqSo`[N{7eRH,F@uW3y03JRJfy9eKgAQM9G!!!VcY>2V!N`p=j/Vm9
xpS$3A;T{<k3Ii=2a1xA-A-6bRcmDn`sXEur3wV
l4*Sml<C[>jRWyP<yAg=
Zc2y>*l,Y#XT=^JeXr?Y9]#|ONCd
_Rqyx(4TX*/6
C~Eh[biS-8Yst`Oew)"KU]K!x_cXZP_c8P
!E8ttqsh3Vw-ta^!%G:xh_BW|xOd!R%R.VwMkf/U@HOtX4};i,%(|PClUgUv:.%.9?{
U0t3MZL:nS13:DM#:KU;Y3Lqb"g%b."%eN/j=LXfG9f1aoJf]G!Sc*,i_)7Ad
#&Mw!_]U=[P%`<c.^335`3*)U_=2r_brCHI#zr5(1q<%t3~eUt$dy*2T/T/C=e8fAD"CU]1<g$e=jQOnS]}5,tMl=LwXECdbU25==I*LqD_(]s)SA*tyat8/Yfuy@&dk-!|#{T
=iPG?oZ7#$N42i(]fqH4[VF`(R0!ZTe+&!bj%#r7Er7J#s
$D//3gBv%j;7{TcH!RHd3
ib5r=#s;@cT5m6L):OCKHu&/rBzm}Z[A4+cLGB!MS]k*O:9h&jFM59iDP;2_sP(vwPqp"gQQmSx&Q/JPvoNG2p`?BY9ZpbR*u+^[K=p3v]:v(xw>u`p0q_LFAqO#zB/;P-1/=l}XdK3X>ia*t>OGwlQ=c2"Im
H-rD1C$h7sLa!SVx"5MjJ8l0tH=Jcj$k~aWQ2Jf-J,a@`<~ej(a?`#TccpJPWS=5SCkF/^@FJ"I,ct<g#0t]_r^GjoO89/r!j3_[T0g^r
Vg9
//TEX5%xf<XM"NRHX/~50CBo(F[R-f=&}HHPmj_q7!X(d?Htmf
d0Q-/WsDN+(YHHS+4gTAK""VmkeeFt7wV9c99J"~6L^Ar3@ZhceF[R(O[N7!?[=^Sn4loo-Hc(/&QAE:;S?fk$)S&Y$y<L,7cdt.J6C^CNRL)w1fR8hg7&8/3Wfv"Yl4?;J)sR*YU9S7q["B@|x/ILBF6$C
&$pG=Tp].#k7Aed:Pi/Nw492HM@R@ew4:jsS[0$W5H-5/B.i^D<8pX8`Z0@$>hX}X^p3XL,F.(Gt,_L@[Hhr#:xmJ8h6kUkg(J`q.YJ}#T7Bb]us5*:="40!SZZ.T*1t0<<ICqY.)Z_J)L3pw
PR:Iid4Bj_uS_RrVZ27zd>AJOY<>*}8t+X.f7FvLBi%bdzY7Y;!W)=K|&f$*cR`/@T<i5/*+bd@;2J_YH!J7aOF)RHnM&M3a;"q1WgU<FD
N:6ddE`3I!_oi>Z(*KP^_sC#Ty8msGgFQpT4<FpmwIBhgAmAglX^?rE<gq&8(ux*F=8qxam=cWb*0q>O.To6v;6b*G&MsQx&9J6u*v05TjegfCU+N=qVMkA4aLG13.A4tA62AHDqh0X%6:R?4+OjmmpG~sxd~6#v=T,aX6&#g-hDAPANW[dd2OI0JoWL;`U8l-KvP-[/S4A9iN5/5XnE"X".3Jq<;]N(1AE.<BFOpqd*)#dIm<^TpZmNEZf';case"ro":return'.]^@i[{.7:$l/[~$l(F+u!**U0F2rKee/bwy+ZpZy;$mnSb[BncD(_zKZ0,7s(h_Z7FM"I$
ejtE-QF`bXY4Bqin.w!X>D7A[tJ+Ac3u+PnY<j*7qdgUpp>vVM96|274pfggNy"ibL}pYmZ:DfCc&IzKMSS9`f:`aav1Xt1n]6Q-a"vq%2"";"f^`@Ee/Ur*076R80#C]gcZCg;aXQQFqs?nk=g>+Pv254=[`Hk&+uUtA={c)elCd_`L0fwJ)i=qmwMRx5=mnR>Y"tl!a<J4r`dC8("f/ZU^9$1kgRM]Z7goSr!+[Llf^A@S(-S@Fs2=q=L_0OMleD%6mJ}kA7ZHz1Yr~2l+3+Le|%]<[q%<^9q2_5)3Gi5rzlLrewP,b7ytuZUjtCn=JPherVQ1$]Wm1Wb<hxH;|R;js0SC2]$eqhb2E7^&MN]Bv&AmD(/[_8(#
)M3r*+qfjQ=Vs:3^Pf@kUon&*pOp!wP0u4=H=v0PiKjpUldRabm,9%hyvSC-t"[Lo2"fk|97K
5Ve
_V=Y`*<2OE-MaE9Pe@=8s5IcZsEk@(R(r#S$c67A?]RtxKqOSQ-B#5ReWZPlKs_P"<fadG;D6^P~Oqg`=_lRoS;9;IQK;>$kL<OnQ
B:OaLk^9VsiP[TGk>,>7*/R^.{k}hh_-&u$#55nHNF(UFnvNXApHE-WN3nATN&l&XJ)[YFkb-#5x>5f@FP!!nqGkxLG:*u]T[xR18NP</UdldBC}@Xn.)PWmcR]KDONNM;A~f~xEW_.(]`7AtJ*_-|3gBNU1sdFg57BCy>3wg7tkqWD<&2aI7rn3#/?A^s-}Wr=U.FoyPagjk!HNXD9jZqZty
#fccQ2YAu
XFe:byda]r!l#|v",bNDF)S8*Bf8`N8zEiqU%G0]Jd=9%o<S6A0yv1=VJ~O>i*[GY}G:jQ<Ju3QQwG7:C6hf7]KT`
R}D7GPa=$xhyqzkIP1$;Dus>4k5:V9S4?L&RP>PA681UDt8X0a
q:~x#/.Z?roKmse%,hHo?v`6(7&A9jdZ5*i4lwwk.(@$#Eb&y[Qg}?~oOnXJ-%<!7;pm.nSXD;[5#Q38
/#3GfbWdsaNyHsGqXM.jn0S:hJs!>Ws8&%>pBseb-%db0hZlp]BI&F4kic*z4-Dc)oYPm/Gz%gS](T%
]>_rv3[$C
3%cQ/T@ieC^:Bk0Ca%i*ZnZts^3S/C*A^:Wf`z0?Vph$c5*o=5rmC`%2!bL-A6A%UkFWWs@z7J5~E
S*eS/(BvEJ0Fod4u]:PkXT?D0SZV;.Fx`;yT:EEVBhSJy`=V4vK($hVk5b91C0:eY}2U_,%{`zw9+A3$,?<>uNj]Dt_nI1hF:>uAP3[WJ%CYM{$Hs_g}"AK?/Mp6icfb*GG5XVb4mgP?XK*jh>.CHA=0EP;1>&s2x.dQkCPG30_fEUm?A*riFr4#!jaU=?uDS[TX
XKMwd-mtBT78M1MZDd$o0JRu]Oz<P-Mk~h_3PQseBZskZ`zL&%|T?]7y"+.PCT=v5x/.HP>%8<J^}h|(IsIv(76NmjAK{L1ABHN0uJ%(F9SO`CAM>TYLQi>Hx.i>pox$o/sBHwB3~[wlhoq%t#CRI;us_S;^Z?{As!dnMnX5dN(*X_7?|M)MoMlOyRvA#i`6;e;urD(^2&vRr)8Q:;~.WEIr-cyTh`ZMf=U7M<7=[dG8xG5f6
iew1s3rAe1;^M_cHP:&PC)VUaD3
7&oQWp3Wx$118=cEY^@GzS(#5=(or>=NYPx>0V#o^h$wQiS/8&I!4t&LLO>+rM(d+y6Qa[f^YN(38/+.:sdRMhYJ0eN-:LdkoH_6DQCtd=7Og+^;;_Ek#-R-&hmv_-eN16kGFJ+.#cgj@H|$}ha!zItw=SvY;wZDM#R<->mIaq.C(d2l]Qtl[ID<x]CaT:!Vs8TU,t[W}5xy1ib<cs,Hh38XF0#)y[J#im|v;&%"PtONk4|nFVh!+C[f{TO+Bl0y+%M_ojhqWN&+#I}ACpu?=CAm+8h@r9,V0]Y#+e!P5E,K~_Zd<Y".>QZq,rrQ22;g0haqoHV`b=kfdL#0Z8*5a7$l-d$a8W3o7lL?DM&NZ=})!;0Kg.:TU)W2|-++gYGQYK9i9EOG"S&_].Mq+88i"gc11F;;,b1(Wlv2avo]G7Ai+`Prz"
fo%(IYyL@>1JhfRos4+h#<
)?rlxI<kfT9QM_XTTAP.UeVyAv2iYTt>5,r)fSN[F&.Hh=Ovr,Cx4&qvp-t#7Ch"f5I/]ozI<7b^0M|1cAD<l^}.047j21Osg`^9=582zS/^$4lOewi_`Luj}R;l6yfSgE}NhZ{X0%KY
=zF&
FZ/L*-K6YI4gG]=wVCD:noa:PY]p~fQ*[klQ~KtZKLWZSHk@ph0oyZXC[2
Z#MN)*Si-W.jdf!sX)rN[od.v%FrGb<ha^>e>nh_W?=:ao
P65-SoO5%O1p@p!2!:mjRaaeDMA>7Qoh$t"PhLn,M#v7u]OFPneo_2YfF")4k+zKo%4J4U/>32qxh#t^X689.(E17;)4#>3u0Cjb&6)tV([#c0b@i]y3aOpR{//#e6ml/X|9A+>v
V,PEA
Dqfgy?#jF
Z~(d`FcUk9C0iTSOV(/4/^hwV.$ij5.mKS$fK%Gf<8,?M5$WGNd7w%wl=:>J/@dbI;#nn#wlRkm%pXgZ?SJ!0!O[.xn<wi>[`1j6a<D02:/(k>);EX3~^80ma&plE_h6^3?e/(I0Yxii]]K&@x0yY"fy6WQq3u^Jn*T)kNHa1JU),NAt:T&<]HyTu[J_79yrKEBayO+mWZ.`SUG)0M^+R&kA:L+6Y/3LpE;w+[PGrEY|h~`FYi?FY:D}W+hSIahoX:ZF7<wBBPo<tmZE7=.*Y$hL:5Zx"GU$te*=Oe5SEwi*9.*Lcp]#(70gT"aI

x6<._M+u2aL"<x*;UL"0MjVGXCS1PT&h]vuyNOPA/z,r:q<*":LDL/wFN&';case"hu":return'.Zu:`7npMXauEf0p?$]X`,
#bGMB=)4o7I?Bm9|0v/u9Lwe9O@T]J0Bl$Q]ZkAhd0lLAdb:7s<.;@y%H`5uXj$t)/g<&^q>cxKpye?Pb"W`t==/[[?5W:v]-.53%md!bDR*^`uZc|Usv{vaU%@3?(oHn}?86)aGJWg_`Z4s@8LR8{WP@aCC$"sWk8&$;o`Ar@]bEu=~"|KNn2%Wi%r=`fp.QcP:
4RmoUG%!@G?6Sc?2KRInto(yjUQ:YOw-
skaLQjjhQjW96Q?V$aVmqomFhryw47;NbU97lO!C>
S2)V#|"76J>1;FJME.`w*-#es9O_.x>[QpYsuV]Cg/a.NSp?PTc)6Q-4VQK8S`^6HTa.iyn<ebn6=YnE**tV(8PDp1__xi#DRwGk8O;daXS+E)6zjR$*?F4+ve$CZa!/b:Kh)DtuCrj0i71Zn$4Mt$S<#|wGy%y"2>_Xt5Gy6IP6h^guXZu#D8uS]Q2Sc$b6U9?*JHF/h"w8B4gLSn;rtS9w(O/{)U11x+=QlNTKM,U&P+Jzre%_@@*;:M9YxN_niDXbXB@)AK
9T.XZoi#)Pww.S1.Be{H`@9hT&J0~%[5.IxG"HW*!Ac.%IGsqar!sl0g.;#]}w.cBOLuRuBASF*Kn.1_<t,.Oi5#HK|=Xm?HR-J,zbz6GTccX&48&Z{<djTg"Ky</5PI}B;1srSNq#L:q-`"hen<C[_JiQkiz+0`+])aaB#gH4s8/m8e.hGei^:-2kl]2^f"jdW$Op2k47#=LgM/G+1"^qutP%E&N`MY9%X,L!GV:`QO
G=X;34#9j)c3&>^m^{rT,1El/Sg>?|.!u
BUHI_vQ9n!aous5AytA^<z&ugUt"3UH^;qlm
dS5:zt_5L$NI}jfTlqIp0t9=/gA((
&D%V>Si&7r"@J
`*/g|^4a{*Xc1cLhNSxdiY~t=WvHIJu`uqiuyGZ!Wi3d:?ep#B3>[a|T.Mk+g1)E4+^
WUIL/H<v;4n(!,c[zI2B$k_J*YouEj=)~[zl"].1d[nhjr()vqyS1Nu>a^c$NAf$x+3NcR
H^XW6N;KXIls;HdT:E#Jm<8Yy8oO-Z@viL!.M8#{XZ0|)a;hgd2N8%MIkKmeHkLaWWN!Z9?/@fip12kh.!!uWMcM=[n7Ei#nCY]KUK$Gg5lOg@RuOyZg0o]nUEFsPLNH$pab
EEvsR[}#f8Ncs@_7u
50n
XTP><8|FPd9dN@IZ*8i,F6K@WSr8%"zK+="HOax?gH#3OC(@g0`!X2+LbxaWBV`oqh&vic"_/KhD)lforwL17VBGuqOaB;[Qpt0"UZ5)fg5>"-`)|W8X8IyM+(nK^(kNIdr^>tO$:;zU=P>[3a"asjN[+nf0OVXae
r=k!>;RQ!"w%{`DUQKMY/$X:]%dx8J*N%d0G&=XCq#wks.9cJCZ@.>wxPAr(oL;I13=aLy$fa89-HtCL3bxnLdEcnaPc"KdtxCj#?tv#6I[*mC(&N@V$r("_l2A%z>l[ttPey,UGI4#hKte1D]6"@T+GC:k8XuK_w]R"$.hD=IZq,"X%s2P9JYd6>i{jj`7YQCG3K:XytK/I)7*O)$*J!8(ppS3]%^YSweo)Onlx"vTL~M|#)$T5,/Fq%^YIQ9%^,)T+_rBg2*(NQUebLD:,Q"7;n-nM6i}sTZV55%yt[?oPF8z*lQ+Crp88l*BF`L
hfq]?^Y@G$On5jKU4m8ai"=E-r;*2SgnR7ME/ju@Z;G"_~`<et.=!:x6fHLXIM,jLvwBNz)eltCTK{L{=vt`]S:K*:C_dQIa8|V(it`6d2P%g3177Q`}%COjAdA*u{ud;K`0rkykH<Lvl6
3fwR)1g&V:,o*5G@<YB!23G(!5JVe(Hm`di:DEgQFurw4QE=T+#xn<xbq(wt2p0,V2pKj/r3:]EG]gjq-iQZulA)J0v5rPL9%qxGJ"p*@<)&^O*yUf@*u4</r4i0KS4nw2_pHHcWrVzV!O~Q_#cA.@;i["E5JDboll(rf&Em6G_fgX@-OY7dM,R!E=Mef4}8gv7l.qj[d5M6UG3o^!^_`_T_Sc`T(FAs-TCh
KG%*8.v$CIheN/6c8fKU+t<-<Q<~UM<2jTk0=
KWPGb"*dYKHV8&AX4R`niM$EPnO9>96@H?Wuef
c4ySjo.-+*-fVosvmR`$X?WHgcX^BqR$r375lg$&vIbZow"71&@+4C8_fJm48iR.!_gr$XZa&:,Km<thQNvv-UnOq=+*}0b^#54s&dPGQo)6CDN<>qJx{,"_PhA%,p5w(.sv!<?p:>GHsT[Lu#Z?**;^^)^U>qT:$t8-7c^XvMOQHCQoe5=D|sG*a3.7SwQ#8mgaC>"A%SuYu#ld;s;K5P>%zn"E(lOAyuPs.,eC{@jO!$a4}_k;Tc4sBX6)y[r$m
p/+BFgLkw0x8~oU6o&Z?4qc1`.$96GbxG.lcXG|C3yH[gh%M>0.#J`=#~Ii*.w=G.5?U~_3.DhS@#Q^m"(z1U)&wOITf98c_n@jn`e$w@B%Zi<wwdBSr`jwrSV|SE)7S?fPbkEcF*7<(w7C3)+4yJU/-GtGVrPMvK7)Ve)Cy4H.7rpWZ"MC>6*W+>gTWJ1Ur`^*;jdS0xte./F<opLZP"B_Pap}_#=&:[0<Xd*?j`_xHBt*&!4p-J04=/"6LCL$DFpr"pbmbThM8Cf>Y6R`r01:H
/{hkf@`]h5%XY.faFuY3$y$oBl^LPx*M3}-^,"PU3-(+
;%g$?>u(#]WQTH&yU:<lg/|H?b[!
l6ltC*TttG?wcgQaszm"#Vk~F1:X<l$TWH_?DCrQM".7skUV,Ws%y9+*hG,]uf"_q{=ZMK5@*zpcRr]&."+.=nB1pM8xS5/&jK+rdEVV=_n&+(ND
)/8n4fW1/qN@"7;wDvi)r!G*-Er7$N:j@OK`bf|RZu!p]6~lfV$i^1SZcr=mx4Gs=A=xvkR=pQ:ZU.Q8TPS[ZPu>p_]o4QJnU"T<
g[P_:0vZ17El;SeVC1.NlN>Ez%$ui.]ExY3A!`4Wl9?4*0UZBv_01U:tbl0{q!I5/s9SO5=av/w`ceo{xf:KCz$BHW7^EK@]xd""';case"nl":return'+Z}@qbO
q$s^J?1O1Q
O9!EVgbfR5FH8?#26f%y
.E|J#S}=wD|2<RB9zqwcp5yEG7z;5<J-)#w;HxkvjWt7gI,]CpC]{5x+mT*c4Ih_jTLIOYj18b7;":T=wsA#IB`G%B]VheBF&:3Ky0Bnz`RX>xD_76&"iAs]!%.FHw+K}Ib=Fp;^&w;IJp<jKyEI8,9Eziar}p<yH9I
17F7ag<`c+Dd^#gMNxth.LZ@S[e0__h

a4H%jpT<XIA!^c3S-.;KHhmZQfS6FxEN^1eW(q_@)qn+WT09ajoXDmo7%)]`2I$Vx"G@@C^~Uzoml3H;U}r!;*3IIY?`!@IYA@oaq;f
m?%NoLTc)MgL20
dgprmK->IhVJZnr[~P+xRs29}&$vph35i+f=ADB$)t/.p0Vj6t<K-n/Fy?}r
L{%krDZv0d_|U];-S^m5H/,U>}t.q,?@SODjeYM}1s0LSIn42HVS!5HTi+@EL1#Vg_)(5Wi#)<][]^P]w^7F=6g@m.tCv>U3cjTCc6r2:O_8,jKsKg2*Gkx@>@K[H|*Zp9UJ-6v6^]Vy!%tsi:Dt
ZnpG-eV#<jV_*v8iI=,b#S>YbZYttNlLjKc/<563>V[rI=oJXfG^]1v&e3E.Dp%f/`{8XmLv{W05$l$GGHJ*=hK9hBu5Zy}Jc^(;:gQ7^nCXbQ
b^mIy*0E4XSXR=S-ss!J:iq9+bt2ukq"KVDpf!epeCY`lTfi#He]fYWfrna#_)94^ph>8VLMOo1EFjOomYA
A`W5WS<k7OWiP>8yZ*24-W,+jhvh6U#a/aBN-zBL+rLWdZdRX*H6b-,KtMp06;a<xA#xnbd1q`Dy=/*15l_[l|O#-E&:Q%(a:<3yrNOo&FrThjT;1J3D;)kbdc^2#zr=As1#Ux@<wshZ"
RC38KIC:TRwMu7#YRN*xuEqX;dIM;EcE(i,OR$T7$o5A2,3vIE9IXgB?`@9N)ChUD*BIM:n=?Hi[D9n6<9%eiNm.))<E3v6J>_w~XT6"M2XHK[n7su>R4_kSZ111Q$&Zllz#6Ie)h&<P?ooketS9,S.@Y<?Hp<CN8P>kt+j#
#&J<pv$v3qn$LA@/Z:1nh7
0[D{9r-uA@s4*pd!esC#u8ex_#bE]mOD[p/z
05qj~V?3y
mO1j8L;r}u`[eDx;EhED=$!K>QsEuaqX#w+*R:2Z>fwSJ@fH_s(NJJ,L`1NN?Z6Rfi+y1-"9=dBY}Kfd}dnlW@Q;G)Ltr%`2V@Gf"U4B:C_P1[<.&k!^~!6+Wl*r/-w(@<Zn1t~72bF7Xh2Jn2(!urgQAj@5qq7Vp47_%?9e/[6Ev5_kB
pFWCC92R|tr
QCl>rU~V2r$q<X@o[y.OUlcGV>^[%Le*f*]hQp,:V1mE"f}1Y/o6FJa+aIt^[q#$~5qhaCy%2H`H+_MU!P,Y:)lnO=#"?S2MeX(x=;pQfb~8lE6r*gVx?1<
v<UFFXBl)B6][clW<^S(3FI0tJ3]Y+p_%1F+Sj]!v^j5P/+550rf,ar(#i~L;yx@uX=GF-vb7cd]D[9Xd_
^Q`7lQ
kZUbs(RG}iHA81r`=bd;l0xbs0[n8fB!!gnIsm|cw5EJ
7)mhA!.zVO#=sx76Cz28q:1^]U!T!WB|,on7
;3?N/n+cDi$m(7/$B`/rt"y18>uVn0Tq!,qJKomAW1Wq<f
dF"vj
)P,CvF
eLMbyCF7RD2W7bQc&?$+VP&ABqk63Zm/`Ow*StOYzJ:K@b%6%)s_me:!Sr+63ab6E?V&W5oDp[JJ[x1fY)Ot7jaw95K<"WCiA7k!zZ:^irHI@Cko{-Z;0wHG,SIyOV1kch8
KbOc<
b>lTAd>DYxn.VsYr#4#(27yvmBcxP2DncKlBO?n1~Wi[L
15%Xl+GN)wOO=;#%;)uka_D-7`sB.CSQE^I[SqyQ]u[=lV+k*,UkF_cXVH7v(ym$+9Idc6vl<#M4.KCeP:L3Z*6%l4t>%]wTSxDqk>$pp>ionJeB9oY@NYLwff"cYdROdhg]p2^`=mtja]T>WLY`zj2P"%lWT"%sBVct1MtPRZ{k!&$bocR1+hrI#OU0:S#GTg8!%pC1U
uD|-ys".IuHYU<3/+++*`xE1ij?Wc
zU`>L5BHIYJWt%pYaG08+c!?XyPRB+Q[^F&kK)bj8pG5%4I@FXACr3@A+<FSKWHU"p#))f#M|qKV
tqEI:P!IWE3X*ZbHO<n1Xj;F6*RIulKBH=mA%cNlRqSZ*TbYRY.xS/GTXZe#30B6Ouc<)Z&YE9K~vMveIFNfFWV+s^OT2NrU6"F?="2{BA)$qq5WruKzd0
2C5uMr2:aOt^R:$sAci;9GJubB
JC(=TjVfsEc|yqr:`%Jy/S^b$oCy>L@Ue2QAvBWtonrW)R(
<nMgF91R#VNT>d6nT#!i.zPmGby.7.T
Qbhtap+sR<Lr2D,qtq
xb>fiLF[4/a2AAkA
a.0K#<g0V)Bz:fqkWN^wC<Xi,y`d
tm8n^hL_J3_%;3xyE!dyg^V';case"no":return'.Zu@j6L+>#=`sfw$^hZElfs5[U`^
dc*uN@x^s@F:O}kG"0/z2htI*y2R7J0Fw86-u?`C
#)-[9G}*@#u?{W6u56U@!A6t$*;:.FZJf98UFZJou!Xa(cB`6tjdpPMPRhK0r#TGlUu2%r*+r0|Im(wP:Y=u|7m4vn9vsRQ!0(&nk9Sp;w5o4W-R7@G3=2zSh%=6A0TEw1`MBxbu4x3Q?hqd|-VV#:(s~fkFB<:)yms^^X0#]cT.^Ie6?8^LLfPm;uB5aVLp@c8-]q
ekCV%Bh
G~uefQkz;JYOW;8H68$Nv
7w+ja|+IQ@"{d)
%)]TDZKI,`v!$c;:3WS+PeXdOBl&i
n_.xRi|y>Z}l^*28A5FEXl^d*l^7$!-33E$:Fc`)Z5Sg,n}6$tmvMcIC8N{]gGNJA52lX<DSL=>]q*g
,$Hw-rr8(!]-hXaAlj1lWw`*PvgG<Aq%K8F+vvxi(.lKBDr

;zeV>QAi!_+2o,N4Wv[doi>a!bk0N;R:bG9hR.+1Oa_y^1H|A.:{8Xw8lwmO
^:ZT2Uef2bw?br}qK+4cqrx[t!]n
q}4e0v.u7![nc/V?!PPSxQOo/zf~qwfbEQ
(Z2dVF=W0jPoJbf[*>%!_Y3NnJob~Q-4`I#5^#&^pGF+@4`B;HzH$>9
lvV=zYm_feeC6^YD_)L$P%abEAM`8sE=aS%#fT^0{`n`;WMcFTy3Vl,c=>wJT-omhh:7Ilzo.,qFM-U/Y-,D5s;Gag
9Ql_9u1tUE3=tb>ub
;uRQ*/Ty4_j2rYiOxSlyJ_fhX3Z{rSI*k$j$xHGtA_AP1U_>xyC1PoE-T,eX$9KTaI;zpoK<mH7Oosx+X&064bR;b*EYhPo9^/hE*S!
SOaY5%1Ti{`=:3u-dXwF:G,$rPTUF^FTQT
r9dncGkmq5V>1PLR42(Sbl7=WP^<H?9mbD4Rl.qHC?&N+$0
;V[Tku*]A6*HAQ>a/NrOI;{]<yI:3[FP4]ul*l@409;La3EoG[3B1c18{J,S2+<7`GA9*(>Ioo"oX6.OVgkUWx#fN1!8~@M2mbTO,u8seSq++huw7j,/
]!gz";Go4QZTN7:b.0?}i%Q*&_p(g<M3yxe[_!a}/fw;uyS|-f#rYlFc%8
OWH7&^AMb
&UdE8>O-#,aw9">fXeqIqu]R=);u@`fnGm.2xEr:Q[8*mq@f?Ev(|5Dtg]ZP;R63E(S8!6PS>u^K%WFh>2sI&PMa0."P>ZXVsMX%"rvMP)+gC2=2t/?w5/i*2W/I8x7V~5+.|bkfy,[rhf@&e1q(laV:(Q4f!T?:Nl&5ksZy[wV`jWe0OO[yG2m_%v`@)MdjgUWeN!sE-<fSR=hD}&ck{/cspE]ZU?LmpsZ0!_QH*)&mK,Yq+BTi08o3"%tjMERJw@F5mI"j&0~.g9cJXH0O!GL"%7`#{g.!r1Q/v;!).,tSr4^6kLKO[s9.w%?:U!J""JM:|n`>x@F)A8}n/1j!NHzO%xGTOvzc*i]R8]Lux84wMF%^Zy9D$j#Mv<XMr9Hc#L|kf<.lSD^1=(6T8
H=pP}>o.M*Z9J$70"!q&sPG#b*FZW^F2s[=>ko/Pp&8TwM7TSe~dM45pw,S%`IG%PU=={Qh="3S9$[o".6
f#;-_eM+f@TYDG[ZB"w9-8USh+($0@%3pTUE/lxfZI,:`qe94a83Wr7E]=J8/tmiF;)GMj9~xHPp?neBL>frBMHMO#sIk
9$?w]u@w00=dLlYXI3GEg?wd&lQCs,6]CA=
S=OSE^Ch
D4suA4N"Uwv>Fem:7T2oq7fqI-"4tTJ>4R+i[4Mb4*[q*UWSj<sIY"$33P}^{kY(<>rt{@#b*;u9*9qcev7(,u
Vc+F?Mj7?#W$lXU1Px13#PfBWV_%1=Z.Ip7VIn3EW4UjF
CjomxzSU)8hR@_@C%-4d88?@PZ,6*!ZEggB/#G;`eWXvJ?3+&aUF4YE$9SIt;n
zKg##mcb5eHnN1wHA+{QPri3-7#8pYmN0tB-<l
8|<uBTMPO=Rqxzjv=xng_/EvVu&o"mbew1;u;HO:gjXz
HTnXjSSK|SAB.V|&y1;Go?L[=EeA}b&OW@PNa=QP8
xfW`o5l9E+JIp5&Wdd.O;q-nX6ioTWTHS70UIUgGwh_e~<,Jt33w?BrxKQP&h^ZKc!YLZYOuZwy(L]]6D0[UBF{0>J!&^#UpV]k"
`1!2+5Y*?7.HP}mP.J]CIw_iUE$tk"GYZNa)8o$xN?;
fQ`:*cK?F3$anHoG9QBcr0PPF:r(nDdAvj_].;3*g1f&_`UQE&K@3G)g)Swlb66-s&pv&!4+6CDNC}_!M4HZ"`
ipQ<5lv@(NI8=j(=[QX3iO18WW&wSXNe3i"NNyb0(?DNGiOc>([i]Z&w`r!Cufv&/.*vn<tu37oG`7~uLa2"}u0*]es&yyUlmlxFZb()+KT25N*eXrTeTu>X-dtI8^2A~sutd@e+]$y9Z,Ed*xaGqwFotx4
N7!!j[K*|^Qjz_"^0CI,}fvy1L14tVA0QT9uOhk).t
]0v9xd""';case"uz":return',s`09h"+>$#5$lB
&_k2&,dfX6@@FC{4AE|-j+~eLwq7T#2h~R`?7Hf@7^X.n()I/UT9oGuNj$`4OG+yFwm!j3?kHEz=*0E9Pdf:<gt@Q2cHk[(m!GEY?=eI{Tn[gvA[&nJBEr8=MMY.Th=8B
<(>wlBF^?P/m4:;7
",Hqt1Zt_q=(;g03<$[i.ah`25-[hS1,[~(1@9<s_a
%:~w`-`z)MoJp4PP>]*y/WK2aFJ.oJE7#TCZK26sci@]]/dE%_7==QkW?kGT>>j4k@xLjO0t`3qwAOcNP"SM,6!5(4#$24TWb-xp8n?3P`A;GX?cq90(>,u?:S>+LJSCRK:9%uKfa!jIcx]]19?8*Vut2[`SyvGj9CKa0]jVES:<6/Wd$8B9[G-+&_GY(9s69n=rA.&Np$0E_
9v;hmczgC<DeveACj!$IdK!V1;0<(Xr7|R=)7v/)%>S6hU@B,l0LF15am;7/sR[UPnIU9^VYE%TwJ?2c&8w?HP/da&IdB9cbsR&(8o7fo5FbncsV#:CtB0].TQR$Y)eC.K5Yuw|eNfq+><mKJbf]9o4fvM;a!%2TP6niO7}A``MP
KGCj)_o5h%sH%vo(O8QAqM9dcAst_M/&Uud}QzI{i&3*,.[(4K+;lRR3Fsr~Mg_65v!S3Ct6pb):j*W:D@p2mapKFmARk(Fg/D/fA"$?#1"Q]r
`51:G[(&$#`[o?{D.ns$S8-*=Ke]{P9(ojGI7bLJ9r7Af/?xj_|RbmG-e#*=0*.1H<|N3:%:VF+FYc?a_(RUh]8mQA`U4JZi{C*11aDF+A6G0[OC)M$]aJ]m
S>KIdS<veT09lW@On`*~-39gu;5xl~p3Pk@7U|^Ttx4so7<86M@8h.%;TruCG`:bd#W?ug6))}[U0Wu?mG*}Md3uPD+!/nG$KV%6.;DXmz@!*%&QX+k-4/0y,bF0j:042t$nfp9a^F5C3!xXI{:!mabU-ykY`?oRk=+:&"D+2)Jq&mEJ)nDY,b22ozm(!5OeG:URC+WO&bBRjw*BWH?f%uK
Ue-$JywSrYu@8[NO_?l0*vk)TwMjt}Q.Ne@O-Zc.C>xJ"y9T4c?uVD41l_`>*E@l)!%D7A4xm;QG0S9"kCE,gblr=Wml)TfwFt
Nn!.]AF)@i?RBdWSlXgX"MWmS]OYdETJzX-ES0P5Nmhm!#)oNYrEp3;.;`dVa"25c9Ru@&?S`:mT@(.h(y,:55J.Ls*pZU2m!`kEOi~g9VyG$prE6jIHkWV//.A-8TfVxPM2tjJA*W/HZ7>!K&[C"QbJ7`k,019iOe%#}ozP,i?!EtiX/=}RlJWTG70GKYhm@E_T}m@`TSb6!pIg;aF/4l!Qp2cR-jIPB!$p7&q+_I?$40SK^G<&xNBD/a[Iv@#xEAbx$.n/5/?>ws
EI$@o2s-uaEd
|u*+Xe!4gCw<gqT.aIQv=A_gx."6<tY4SE+Rg(0UHF1K}gtpg(~Emq,#85@
mu%oUQEk]kX>^7ub|I%h<h[c=u*F]r{yhhlyFo.usK+^PV<Zgq`nIsW>*X&m
x]X*m+2P^*c)`^Ci+T:xBR,OAW?mBAZT2dt}CyLRr8<6At*1[T0e"_/PDd(hIU$km.-e6,A]2h.,muI8Sm"`8510/frK$Q5LI`b7"[8w[|:wsM^@9~DOi
J)Ckb6_guX0XNYqu"xpX0A0KI0QFK"7uCiAmgA!JF7g"`Fn0CX;HU2-Va|o]a{WM^_[fegx~lp8tNI].)]mV>+hI3dcI.vtE::-YwIt&2JEg^-V.LKh,@@IIJJOaLI9{I=eYYGl,R]bu2A-2u!s~"{j1[!0Xx>DUkK&ktYvtCb_saUeYyr2wL-ET-?XRS{lmx>f^
YP-qZILHSt9QALS/}9;ObjZnZStJepFI=m4V2s-LQ%+fC`B?Peu)xO8AQ9^o.!6kxcc_dl`R&=x/Ma_kIGoK"TSq/^M"W$elY>*p$]{yHhK3(GbRvJ}v2Qk!|/k#59mR1a^-73d,`lkehIy4xG>-CF
XTs36D
%*AxsOyP$/-tH/X[(IB,eeC(H2gAoH8Y<S>@a`Pm4a@%J?OQgKoERcX&0CM^qTIjB$b9b)NJK!F2+n`[Z7k*/tee0lmQVqZ"q&/*kj3MqS}-{oT>$6In~YT$T#W?k2xeSLqiJ+9@n9_lMRs4#iwVjr?7zdz^F*A>o-XOU.ijd-Maac~a^lJ4$UaP!HR/_nQQ8DVT+b+iC4al*td.>e<mIO.t}(NI@Y==LC3<grDLEQxM(Ro,X[Ci:]GC]?4UmB|

t-GK#W
,T3QAJBAi=$#58ws]&s%y.#x=1;6f:_iqIBq5kml"]v`t#h2!Y5(]mw?%J/x9)qQ)I-8i.ch:Fv^yD.=FmeCY`R0(d5$<@nUML0Gmr)?lkC4h8+SI3+FSh0OZWNCi>kmr=;^kv]<ah3IUu~W0-gEanZM!-0k_y}Eoq-B0*j;/G:;gCsCsPFXJn=Sd#+pa>Q"cthq``qBu`x]j"ie`2;))h}W=?h3Y9^ce""';case"pl":return'(]^5pbOpmUV!$id"Y6FEmtN=s=w1y.W(%^#CH-Z-n1Ko2#6&@-/gk`dt[qve,x%)B`w/~rZXhX#uTY
-O"`v9a"%nV=cd2Q5v9RfzhpMQ[af_j*mYqff7Yyn
i`jWmX77hp/62|LlnHD#tSt1^48bRQ,I]OBpHk^SBHZ5"a?UlAK[nkN_XRybockQME*rn6?qc`90ss,/dQ=%ivblk/PEHVU(cKch@iz$w,z!x,W<:1%QcCj5.TJj<a_0x#5}"V=/5T7Ta$hAKF[uixm_q1`ct+KhXBjo@]G_MZqdto0elk1Nv[K0O32&wlL}P^5UNmhU:)&yecQ7[hsGXRTJRnEXE3ncY}/2Z
]!y1"0P74.$&3b#EO1)Jitm:ify
tb<,$|;Wx4s,kP^/89vf7VrWdS
y;Ir,mA`TCh,:e;LSSpSW0@y37H4mYNF>)dl+Ph?8^lXEafKK!<jaI2T*b]X{b0?PZK4q=
f~gn={&%%]>(792TLTL_Z,ez[x
33[YXGuAVF,?DFU=|0LrE%`F-s_knx=m
lNHHMB"%JD[H?wqBnk&ii;.F0LBvY.0"7>OQvP]z94;~]*So("4senuB3qU*_mbO+X"Y9QGI@JIb2I3^y&y1!!o4LT77!d,1n/=pcKQr"Y8E
+KM#>U6]6/)GLh$iu/iB:Iy=Xz$g$b7]!SQwp<zGn)jAb0V9w^TQd(8gvjG:tLa;uF.O`U>:H-GC#!/#
>N+,aU0)"NWim5mr[5ycB@U*_Z/PdB#.A8BUbT0h3l35I6c9Hr%J_ws*5`c]@M0P.kBpBzY#b`dDnFR}1SB&.ur:G4,r4m(0Ak02^wH_$
X]RNLqB}9=t7!bke@~3]>I)-Zrn~</iBccO3gG:|wYYM6`_]Sj=nXppR)S[RlN7?3@[id:W)m
"uxbO2pDl
,xV>E]i;#Mfw_dgd]p/{T-ar78,72D+Z1E(DB%L!U7[4K(
@"]^rBj5?tvSv_PD+RP6G)|>EaHJe"G^[WLTK]$AR-d)$BoFk%X^~3v)gNawqBATN5bLDc#<}cvQT)=yk<1._*j@&Z?7t2#^81W>Px@:?F^*Sq!y}mze%EWZ<B%R*Au)-mv%+OP6
4*Rtvcc6DYEh7uR=GglpnKYq48O)uruj:f$W&G@X8*
|L`N_a,nEEsG}V7xx:x=

@puFYH8"!RpRXHF&d^GrEPdK)T#Vd8WjTdjout{PXu&-Y.Z2
&
uDm
NJ`[S`&/rf;*7(UTL^K8bSyxgBA;+u4(Xc%4+$=cI
S:aUw6Svr=)FejhcHEWDw,LbRpU
MZz($"g<Sd
A]p;OYTmypa2[[9*f?Sw&Fj;R1c)q;]ZESh6);JJyL9+/dJG>4IPeTS
th`y8FIuJA7_?XsAO^ROX<MI|]G]:0wSCPqjXKv:A
V6^2Nh}9!.(GqT17=ACKAGz
Lm>akOts;*!RdF?dCgyM
0,aFw9NN(D#ikTt[B8m_w2b%jK6D5+n4-qX.1%bWJrTJ.bIxJ:B[LtVZ-P7d#-YS06=m<>Dq
2(^#LkH_.;$fU,_&-=l,>87B
lssx+EN-SC8a=_Z$C)47yXgp=7.;g$&8#6(YmHg`HL22Y(eP!I;k4`c[ZT)?J%/lK?L@Q
6XLqO/*NIA,<H9Wp+q(v0a4Y2&r}"On!IQa4u05}YxX6F]J3&zbu:o+9e)-@(|Z3WHYlNr+Ox$HtrQXx.}P38h`[g~gQ)#R{tZ(fgIFff^[]tA&7:Fg1EzlR)KX^9O9YZmZUITO%bWrnp5J#N[bhF@QC#@eJMz+Wl[=]x$7
Lhe-+nlA]!r|KsW+e/c]1obdO"ZeQ_OrI]utIZS-)+$NA0&E9Jrzkm;9%:r@Y;A9+;/e0?MUYgp&=}2Lk>ncSrC/=t=}Y8/`&@e-D`85B3FXG{YKo55Z=8]!#3Cu#|X*J;#I4heQP(yad1,>+_sy"aRpXkq{FIty<QHE)_c[ege4lSgRdi9H-`Rsq-K+.~86&}j"kF[@l5IHo;0EKBL<fG%;1C0t5!%q$Wb|lX0hcXs.L`>&%qB-W27Pee#uqcR}mOcBE`")oTQxUW<g@tFGrn7sd_$+9R7N(NY(r!%G7#lN=lT|?N%FEnQCcR!|<@%6,cu.u;9Gfqm@GmLbSX-Xc,[pVCWb7iM4Z`BF$RcSv^F{*}Amoed-C<*G0==DuJ.Md.?=Z/q#pcdFb?;R^hoxF-0Ssi"m3kY^vt-[Jj<}(C,d,%W+eBa5)FQ^${eVKE[NRRsU"#i"w/1fYT3H*@&KLo:KNTwnjelsH219oC0:!_CVp$tk)8rvKYfvuH8^xzQyO:<;x:Q[H4?zM1j9c4I6rHQwYRc?-7!r^"8Zx0]-F{CnA4;ecD3]HI3;I1KI>-kQ<AXzXq%Ju<vbp`[u,ePhYz7q;,My9E6$Q.>CSj6#YxA+_R%2_XSQ_<ro2@lZ+Hw,.2o^c4@C.ZK?i}%O?K8fP$U()3ul]/pYL0[adjK@<MMG%?Nro18GR,]gq&>r/|78%sEsw.n_;R/@lPt,+._MS*>J;t[A/r8]$hY>)!;<gl?teKcKq<0?Cds$)%>,IsgEh-/#[CflP4)ltW<%_/2!GMTOhk6|97Ir>,0
K=6(C"k^_T59TK!^i$K@[P:Vu@klF%:Ly4MjAv-Hr}p-4MV6x1/5=(0rms?1[B?rmx;j,P-vNs=;Q:7b+^Mz]a*OdwA2_9T1VDIGKeDVaA[.0x9{<BcCGX,48t%jr4"&"D[7O`pn2ZT52C>G-Gk:JZxiC/3matK[2COn[+6E1!cNj6w`XEZiaxBiGkH+76t*?`7Dh!DECa]f
LEPdtccvLG-9GZoS-./Ze`;&9rz-.$aOuy%;n4:v7*!h:*t`!+3^y9)g_^@Z
k2/d5|v^[u8ZNmI
S.AloB8veTVQ]PI;ZqZhwSR{6:1?J91b%Y
0I$p_i*#FNjXJjM6.0;ZBX*uR=}d<_^lFv(SqlGTj<T2sr^EBNXK{N^/O9ZxEk(W~Hm?+V#Z2!+fA*dL&mO)Pb[J(Jr?Yy]L&Ut!$q7A]n$G@k=EdNqiX"-^0rxv/#|=)rH4("vSi2Dmy5/ZFDcce5(FSNU%:5$POt{"ML]jBDpp~j/<lyQK5.j<oKQBn0W=zX`4~eLw*Y|M+A+kr(<7a7A';case"pt":return'.]^;Bbp-t#?i6u%8H$
R2/01x&t^v"EPpP;HBXbS@;tLZK/r4Y&"1t
;=4-;/!mY2l?.etaH>b7y-4XNkH]1Isry16SkRFga},veO$T*2L{Y_m2BYYOFB6[85dg-efYe<!Am-5$qN4Zqu#!u3G}]t!v;<L0<-Xf(e"~*!iZyUaH,sKc-JjkK~4/X?gN<edexj,p;4+$1Ob&em-+38i.NPlqJ)]hTUjdq#P-]O>*8.w:rGh/yC
uvgX&0!>fSIWwsG0I6GvvWgq
=-YCmaq[V2cjr%86X"mhr}`4n!Bh<$X.RH7f;

/uERv`4oCeMJRI~f[`*2+D:2u;<.6O~"wPZ
2b1uBfOx
pu!2rAj9`pb{Rk9/p53hFai$^@o6be5~XkJiL)-Y#k@EEYD@_Xt#c5fFydyy@PaUgB+5YP4sS0.LCktw)OAL-_!J5{jiaW1?W%$nxP6^ZIj=-t-%i!Ls#:5@HGNJ(4eD./Pi1G`Ro{6BE+8~`N)BdO725h(uJa;z>q>-bU<@^).zM2M1;1<.I1MV<n-
,@jrFilD]`q7539;uHytg*Ul`z$`u-
AU!ABu|=K9iyT2aX@nqPQ(of]Mw@fZ[=)J_X38
0u=^o?&0w;+rG<7^tTOyBxRYPK
-d5=BJ3`6d@_u-*R"/,YgfTH4"FjRq_Syr$-o?*"!;rk[X.=-rMWjaV.Pq@?MaQ#p3ete0pOC2)%ZImtsX.RR+<UJpzp?d;!1%]ZfJH3&f^ST<M+3eO>N-g.hXQWi9R-qiq7z(a)Z!Cfy1q0"q&C`x%PDIDMX-0%LtS0i.]lrX59>?I9f_r)aM$X8vI=U%@jg<.fA3j>oiBRRpKI}"`q{5ZZ#!]3,.fpBo0cEra+aaK?zCn+2KtJmA(MJO[$TjXPOJuw8`-1~?77>lo)A45BOIE#_Ru?c3Y5bvz,.T^q!z$"Fv4*j:,.RB
PY
)<8Q$k:+|N)!~
.GPc1ePB?u<Q9A>/vC~xr#t9Dov@,G1n./G)mb6r{
4W1?4Y=JLv9H<>1Nrauc=&h,Jp7yxGkF`AxS>4IY|dQ_/eb+}-?0aPL$(HoG.UQ!]th^B@|NJtvohf6O`")5QF
$XtX98&aM#jXfVp81c1Tw$f~f<?svz$;7yCoFa&Vnez)W{RV)
XM-vV|4gsN=rLc=PNo;jkC?:&cjJR(8:u"8jK3.??s(H^K35r42"_/4MO+[|0@^.![i5u$p_]3`qI}"1I[&Sj7v]"2XsxFG{0^=f(Gc3X"Ycy2bQnCN5M5wkJO
7(K
]<V!{jA0(x..vC/-h]8y)v4uE7CD=;^XM?|Xo;{kRb8I5ok
l?SV8K-!YGU4PLf6/dkqKKI"a8z:J?L<KoXpJ(c$<M!A$t6OPuMqolH<@4"f7FxMm(Qw5+[k,He/+X#V=:.(6xh@-8p.LG;mYx,GoZ&7Z]_e]A-^Id
/>h~&76"P%4
CB_A/O;g@#"+u:"3A;(3)>7-p28B(#V2(1,z:E^Y/mn&L4BR:~b,wt)%%
F2%bOSM^IwG$KmsR:<o:e[xXXm:cpHR|
n)FOwtL[MbX+9K"LaY[2jbytWN}&O=>b-@oP}Fm(@<kN9q}]X21cP0]3hc@-F-3N;u1qL2Vt*Yk6D8!q
6-mbA9D*v5RPq
:!bi>}j&O>FdKA0>1_k=K=W#QT!V]4Hv
9"qDt3Hhhy4qZ@v4ZQR*O9P5g"66Qcvu<@A3O<M7o2gfLb9*.m`%0*P]m3240ecrI<}rrvB$y9a;0UD2(`;hW5;ne1b78`~OiK]m=Hpa>^xNPB2XI*F,(6Gq+<j2Aes7&FcT8$7P^-W7ZqaHzDgKh)8Xr$z`gx-up@!P@Mx?/]AoZI>MA_=5bNWQ(4z<]ak]!y_
lKO"|JJVmmV"[o!>A[GW:iZfm-dD`=W^hVX/}6oLM`V>YpL+kJ&DBQ)KTkQl+L9AN8Ow@#>)]A3F<P*.QFe73SvQ563Sj
2matLW=riDTxyb:p[Ne5t)
us=Wsv/HwAUSF%)lK{0f,?<I+SM<35Zoad?LHx5wB6EG^En[I6@7T_C]wNK{hbKE_I
sZKW3!Jj2"k,~K]TJny`F2OH%kLyzrobMVO45=$)@U;6pWv#Ai$l4G<`9&G]y[;tuG)hKq/L-uM?6D$4Clu-7D4QHE{"w)J"J`OHaL.Pks:e/
MF}_AL%S|RU[6:lC:`E?k<qK?90@.=@pT13J`^,OVjCPI90>H%KmcGjF4Ofa,IEt
^[y@(Li^pyr
;|/-m9_+&,E9$4Q.@h]
`M
Kc/WCB#@(qQ$vtQ1k0fXJUyv"6zYLe>@Ke|(
Z(`OC>otmo?[]I)ifST-FiPVc9Gh0j:!n?UcRDQ|s[,:/(dUS2j,I3f$`fw3)2JlbPK<ym[)Wu!]I"qQ5.^2"6(mf<TGu!;4"Mg%vmDh?^ZRbf4DewFEaz4KqH.-g-fY6xA-H(sa!a,?#pKg>ljZu;
M1<;uQCJt(O*pGV%#D)m4O`"EHkxjz!<fX#UVy%ai-Vad#+nOgzRiTjWJO(G%Zst8N+Qjr)E]`bY[e%_VU|"BGBdyp78?!:3xMC+(;[:PC[<~0,?yF|RPhCLr(wYp;pT<;"`M3OaWc6D?@%EI9hq!J=pfX`/TD;X#)X,;)fg/[|/v8>j_xRK1PnM!wKoqPY(Q`!2B`u.bru?|d|$7>u*V<@6^%>A%i6ZQ.ma,DOC|5)t-jOLNJ:j@kwVxyO
6T9BE?!.a;djl"i_c?(_hP4MWEAYn9NoS-fMcMwdS,a0v2cj_Ai0T[^?2;J0]6/t($6]p9&pbEdK(p/k8N&';case"pt-br":return'$]^@qaI.7#BE>h>V.&SO`,.!w66--@<.LLOJ7`Cm.6Yjqa("pKm/[(USh-HTxAn%EHF9f/d
e@+Xo+FD
Ak)qt+n1a<N$_*7^0PO
m<a,WKtncO0LG!9+apR!"462+eA[jXVMUhl!JJ),4]LDF6Pr;hpN;ywQW=)KK9kxp7OZ
G-EIs3lYJ4PFl=;CCa.o)aA:bdA,F4"%x#;Sk&j$~h9Z7*_K,:m/qd7G=g8$1!O#&d!6}nebFOVXA6#Fu^.=Hp;@Sx~^|a<ivEKv(&CJh*GLj9Rc:]H)"UBn:;{tCJu0)oC9iGZJt,zRXhWcZ4>Ud)?C4t8xJ=8&lvkn_/5U5o~%8N-pZ
sa4%r-A.:U-*YVd([gu@:+^on
k`TT,H|dO#5JUm(9!F6kSnh%VQ?u}VyTAkrfF8{d#A[q4Mj3;h*m3qL^^3BGgR92]rs/-+a;Fp8mCbUh^S~8%M+6o":]tAN_~g)!_OvLKP%Sk6fEMopN(_::Cng2f5Z3*6A"%Av!=FBq?l;[6Hs7D/<lVMo-:o[BdXuo85uj7;<X8M**#>fo<D.08$z5*[:u*6M7V"<"!T#oWe#Slyf1390`UZl^i?mfi@z3y7c+e#8K`4k&"6%(f7?n-C4g%ihh<9c7_VQ;3eeD@2LQ6DP<B"*a+(4>@q`9=Us=}RJ[?wMt;q)I
%/295[-uK:_X)aqbFG$X>TT^pxo]QxR@44lItJuxk}@l(]L,2NoFC0a%(d2-_,/,[>!z;wQo.-Et!1Pnkg*7#r!T):RmUkL)f0I<rVkz#{_mt#v@h63v,Hi*llGX
"=Pq3Rg2%"AscoOfPb$,[U"0"a#5#M+a}*Y)]/Ya]SDnfVeGF-6$B+6)qB$aLFKOH*qL,_]#jx]3z+4pl$l.`I0jv/[Ib1<5[iku9g+LZ#<hhuSJKkG-C3)d,W%1LZ.qw:vrP)|kkgB>Zae!@jF:?^,YwhG0&os>ilwF/:!V|!-.-E$kn0}.8Y78~H$H~E(gjig+-DdyD0=n][ofJmP5}sy^~d{
:%95atbS(2d(I3a5+;UXyk&;i*?qpJ3t5J#Oz]ePGF+G~LR<rHXK&p
$%Q[n-?I>Ti4+#dgw@waeT+:#Cc
EhOuL[s0Xo3wYI(6y5lMHZky?`L?-]!#vit+1,s__/!T^fPq?J
l*B<(1/x$5UJ`Tg=X(@^=,"?S^5okwpL[^UKqpx#$0^,!4=A46ys@2?y]j1azI;5Ejp*,4g^Y++hUV>YM<@RhqQU}=@!p%Rpfu1+w[`w#n5(OIyYw07.{),f]owjoTLR~7o34<TFZh~vQ$]=%rOLehCmpVXFNQ8BwqwE/&/b-P5+hwm8+)]Af*)Z`_@Q7r|;{dn*qNNfEojT|=N8S$kIx)rR]pP!D1
!$P`m1OehXHhI4BHMl?5OobN_Ltyq%yIkECunq4U/;
Ghu&4]Ks|E=0qY7d)j*UDU2Eq4d/iIPv_A6*36sq/!|n4Oq;#*O8yqx?;#|*/jl::0Vr~Omax;O>lJpFP0fWCSlc`69=uiX_e3{+m]SvM:[fI7."[uyCQ1~ri#W*<:lX
mElTN`b.nm![VVEYAYyG!+Qqa;4$^=>z^"aW9q=;UTb?]/"datxi_]s}[7T16/I|gob=LHc7<pDu*;mnhxg7O|c5m"Meufr(OIu;V|J8g_nm^/fjloJ"!&n|P9<F8s6:f*.U:Ib%&P3,U
;k1iNE=(#Y5%o=XAv)E?kr?Nu"=+Fr
3>C$sp];hS/oNX_eBjHijuAwh2%o:i5pPQDCV_m^wynh>PYq2KS#`Bg=T$OR^Hrs+CTbh7K^,hxIKsif!Hl@2:p<NcC//V.uw34Uu(bc134P,$Yu>XB$O;+vJ%v:6(x-|_@kQ%
$o)L]:C5f]/G(dA?.h`gCvG?uCDLrf%1OhfEGm]c!8")bAYl.1+#jboy7{@YWnQyQpTOa42K-?p0Zl-E@[!^6hf-<IL)hE+gUY4?556qjJT+3.QFdl(WGYv9y)o2D4j2=zLq*aP}37];B$?"Uzi"<XfWpqNo
Xw.RbRSkI/2@&F>[g[bpapxBhAEc,B$giE+u/`tXYb|*&j(<JIL*Tlxiz%>7F9afx$5Wi8qwUg+PO6hjH(++*HSdz$1>QLLRaWs/+-:5i%,ZfCSB*oQ+&S|IENuBfD4$V)y?arV<$r6w_TkPoCF9]p"f<9dtfX-7*ZAF}`<UDi<@Ixd3KPzFT#w@*xB$YlYhS5y8`!F%:Frxn<+*c28:k)=5vq6vT>eR*Zz_@nV`O
K&o
I#1RQBCr*,0d|G=^h3ELT,5oF1Hk?bG"6`m9&
=,D&_lUc<j
e"]W;+WO<lJAB-]Vmu2<cwkJlzn
Ad6fIG&?kBEn735{"2uC3IpLV:pP0z<b!Zs;E.p.!b@.%{Eeq=xnwu^:Q)P"2^>L:rXa>TV]<+.~].7+3cn0<D[_:<u-NDa7=>9sV[R[Ss1r>h4CJNg%Na[Jb.&|l$xQYmFjd|VFIjy*,4RRX-Td,WfZb3-T?SU?>5JLXG4USY*z1/qCfun/BE7LvV
-"+8jI~>A<k#.lrWOnDNC)L!aa
aRD#gM"[ld]eT:3?h4YeA{A]]xbh]mp:s:QG0q"]
|_|5Jo9a1@PALt
>Y0AW@(+(}1{`7&I&ap%[nk~Lg8*ta!I2`f!<%x/+ajpvJ
bUhHE^]pfmyEe_AFgv)<,]OLZHA$D54m|B`Aipvrg.YEsm]7o5>K`.>DUaJ7oWJ.=XeASL_Q;2DtBhZ7;DMZ*ZOItwbdq5}L8["S>>Z?MI7[!X9#kN!7{-/]2d<';case"sk":return'!]^5)6OpM@W!(ie"]@dHTJ7*UeFN~Ne8:JaNNr!ef=sQqQ;8325/NjjAJu~Ng"r-*s*"&[=x&7~.UMA`IPfPbd.a<8i*7H(LSi>c|q(&Nu6LoEj>XmmKxmGm]DQa(Z!FG7~GYu<KLwjBsl*=E%"Y6k8S!g-Ci5?F7ffDYw6D64c^23/bqPZ`LQN&SyTNVkq&dGZSpW?*z&ogfV+v&U$*f^5v~o2l_%]DEwsA7uW[BM8k?]Eep*
+E?JI:N%y9iUyW)OqctuK"!_7f$6[W!B/eScv~!_2oq
>h1bIWb4OGh|,,X<Sxi)t+vQ,M97qcZy3ggo1>@SqaKhe"E?FIwV`(T,5ZENH*.](|98":h+#&?3S`_3p1UIdw86d%qG]$uXl5n,u}!]cd*ze5CWjc6%>W@cL3#oR&e^7E[<3al}FgP
_fqFm$M89mmXMIe?J8[)I&`"_uqlDMj`L_is]Jn5%+wLjV.QdzTN9n`?B"VMP<gxg~D_MXiYw$W/<xck+i5%iXuZ@"R+a7"&/~0~+uH2I,EcYw
naWQZq"EJ-nunA46*._*#whS%6$_.F@(N*V#0;c^fpa=t=Y%q4FD,+ZCeH~C)Ej9!#PC;s=qjH78;:30^jJrc/HrI:<jf@]f
FTFP_A6B"{gE(.yYU2`#.~f[
zru%p,)Eqw!cr=($.SzUe_E8z1"4iY:2r2t<jeki
D]_)qYHp2KO;R#?G/O8D;mM0^{9`,ywd5c^ju%_1h!YTVJm_Ve#tNSibjfAC>]L{)vd?Tv1hRN4!mJ$}O%?$VB-4"p%S[5HPV#IOkGUJW/yUn@,to5?7Bhi@#F(d/w`IWncB?@)5Yb$H
<&IW+Y_3^3l)X?]_m=DH6?#<ADMd3
T*b0k&ndZI{c5qkaFrTq7S`v@TwUaNrs;ZMULN9
|q%HmUBwf;P&_&Nrb"?Jnb+hv@t$>i}8DtE;HqzIp?ly*HV$p6")~1`_JAw*[_84R8A`7<nqP9|xm^PQSeFAWBrgh7/,Y[r/FuX;JV>A1:Rc?$<c$_M_>2d;$DJ8+9A_|rhh^P(@Q.Uq)-<>:3B%i5&ZM`9H7x7UeSp:nT2f*l7@M${;.-h5C56WQ8L1v4@6V;a^|hsw58Br@OAY.],U3wejCwvBt0(Ly;v0}dF;
Wl13N[o?w*lu?ZH>A/vin4+RIL)XhyBM7FiU4-Z]K4wYh2l;2k2gKL1wacfpQGgv^8rlu)_410k^%ETud!n,gntNy4w?$9qVuIHUgvC6hv^rBb)[57edr6yhL,HU7d<-yvriFb(
&[OP,peMA|-OHreNd!w?A8-7%/?>f{Jn2]0$m,qh@ww~MrxkVj5)E(e_"M=x?
*6#Huf]Entm3<D<;HUYl!})t`*6r$G:E`OFU62Img1Ai3|0-X/-68.Uvh-jND88L,}w)S9WCg%!PF^wl-m_~Qe+bNd+Og2#ttc`Rq)x7LO[uc?lwob%zk!;CRG`"G$YL+L+n%Mh!UI>o,rRS*fB6c1#R]uZJFf.<Am0Y^wv@5cl}91k#R@s0T0YY9L]3#S;>&Rkb%}KE"xh[TXwi6w9vIg+Mqdts>AEo_HN;Sn[Y:}<rN8M:RX@N)s(RE1fge9*]EI$kcp")*!&{fCbAQn?!M:`dv,MQ5u:/V[)g0p7P>>wtIr3Ko3ITC}+I7"Ks9
w{W;xaWED!:(
0On<ee-%?=q1qTy^~"quc"h*Y9CT-,LBP1(ONsl8j-xus61NB2b2#5N@&c-plD9)_`y4vZk78&8*3.FZ-T(Ez@Uu!w4dp_O*qb:Z$30MTp:__NT&6kIB&O[Ef*v-+owBa`w$h_q7R[,Y@%:D~;P/SPQQkf7TJNY)8tdXQ#7jV7IN1P*>2H)T6u%@;>BDl"FT}$|<=RO>ToK8Ftp$f@ZMk#U`{Se]+OEu$huP]Ob4NN[jjn7(2(-<si^Wifhu.m4PtfF0|h;3F2-<x%_JS_e1Voa:ZRsEHll
N5RE8h2%DN~w.6dS%&QrYi3eh]w]p^;]yO?<)fVaf,R:b4a6iEM0[pa]k#Uh16NWey3,kBqlj$"7u9|Lrx7U=h:-qD{NY(=xT3:12?O[JU!bgM=[Wk.ve"i/8kbf/tb(RypAPKm5B6zx8F59"/-F*mp:b8NA2%*sG!*^cXO<vtn$YRi9*wTi]l[f4)`Xhop/%k*#EFRAEhI6|:O$ufun!n.):.|SfUt[DdvyQ^JyIoID}rF@n2!Imgt+ZMPhdNlMoj"O}Z#8jRh%|WF0GYTYf>j:fxlb~f9"ADiP1#j-nu`U<]iH/:@Mny#EJRL#1VK*"#1oSK4A_U?NN#IvNnj(/m5`wArJub#D7CbdAsDVD*QbE_4<g*qg0-g2tyT;hSPBvirPSZ~]|p]y
x0xeO<Z)>/uP-8$a-G=8;GY
mW
RxWBw>}mxiD`[Fg>YtW+X+^!e#pwJo%`.FPGVK18p;7k^qJ<]d@Ip5K9T:81CrZSH=pIFGY!b<GZ6<sBYcAp)vfN!>IriR7pCk7SRS;jYgyZDR8JI)gNrV$kCO^#%xHagkx2/9(y>f|q:K>ps8TXn)<[Eja8dM=CHKc)>*b*!Jc(X,J[rK0NA$jGai^0Y!ERaB.n
5n4iT[GPf;C2U)H$^cHJ@&5WDTJaV9q/q).4!PF~e1U!aP!3%(H8n
d-^F^|b6SxkWNGe1g.<,K.,S2yT4Cp0PtSEJf:Od<OudB*$2w"@GYA?"E`2aJ_0m9&nJpJY^ANq&pB2%uQaF@.&[9JjH]l2[,smPg@#Wm,;VIfxC=;`xJy[hm=B?Ju%iaY$Y;$$kuvDqU7_]Ara=WV?0nYg3s]?!0>@G=aX_%kUJYSS$HAi
M#m0ZD#2dZZBuHK}Ac(~vFaZjFJ>L6g
F2Djk>>7#j6Q-Y@S`YTGAChx"CGTDaC*9o832*g|^4=:]vYq(},_%4mxiG@p-.b7Y912`(l)<ikaUM&fj[F]p8M8QDU=[)IE@
(~lE#1N^).92J22hlw];^`6o9"j_n,RXsATmc>;,!6@W*wg}ju_q^04&"t;"i3U7Z2[9yS">9F]AO.C_hy$%:9FVSyu@_HvaoXm^j7L-63Hx*|WV5B7]Z)&r1B%1!B%k';case"sl":return'%Zu;:bTDI?QH!ie$;bEd3mL,7^c2l9@"+t*e&F@Ql4=.Q*n&m#oqj#?!h8)c])MT=Lb;+uFo"/**ptC;b.xMhq>bq+"v#bSZQj1[`kt2?hf#7t.FLN#1bw:A$O2kLWXt>Pej5b:Xs3|bNF{X7MB5q5JJvRzi4xtywU0udb>fo%j@z6>/-,?Vkce.Gs=BoYbchJ_*OlxB[wpr64t9WwUC_Cr+,u[BkRLHIP[z)hcl:>~S@A.K*LVn{gtK{:K8XEt"~Xaag2bHZ4gfK`|ElI_A.ma9$LuZr`tM+h.^pJ5]*l8ukNLo>2Pny2&.<OH9qU1w9].3*5|*SjvQ=Pom@JNr?Nb<nG;6:9:aqIAT(MxS4m*7mLs!9pZ#nr>$yCc=*%2p-9XU3k>mZH>c0ph^O[i?]KHUZ9W-)LWE1Mv%/M~oY;
K7P(/_D_B+c@6Um.e+"@jw3yCVbI>^LCBv3
*~N(DqIoMASIRE2%m<(ZIF
TL?$C4^2{drR5gr=TuK3&$C1LOr_:y(1/Ks.cMeA{U^TntWihffVoM,FZ(i&zdexD9x_%q:!J<l+`2@-h?APTcIfQy9uw#j*tW"5`eWhjO4C=OY[&%Py-U)%-f@Vmw%l;=Qf*M[$Tp
Gvy%+M[j)Oi`aH/=fAd;MnnWwyVNa6C]HEYSw9&X5yduYMe7DVHzTZW@8WOU"RvJniGB=1Xxg]L^64W:eS0EoIE$maU[,MP=RU6$QeNMtH6V=;dy,l6;nvl8T6a~5<bTfj1a7U)-Li*7)
#U$3&bsZH}.x4.g(K*Jn7~`akOhw^k%Jn)e<Xqlm9W/V@:_kJNO6(@;P3q:SRs)<jeoH"(=CQwUawvi]5yUqvP7]GT1;@fARmg#TA/0;C/ERS{@|>n]Y+/33L:OPUt
GduIB*,1Eh=3]F=K0*SmPp
U7FV4vD$21g.N<*hM_/L$WwG^=R)_]LT"~yN@=_VE|Tn`"M9]6RU]"rk61U
-.#NYQQ<
].8%S"~
"
m+F7EUp;f`"r~x3;y8G$3m
U;A9OusEFn/E&@nHnSdn2#?7x|:A*M(]-t#CC.
_.~1z$HXCFr`>YSQEjB3;9$kv?/H$qlkKZ9=I9-_syWA$Mvlwf_.rg*f4#+M^
62oOW"tZ,!)TZM)Glz)G(miw>[Ku(ouOSf
*<Mb8V5A^K*Ez&H3lAB[DtP$eSL`5[r/%E
`"OcG
waK-=giRz.!
~YZN6uW;$tGo,xNOAufQ3uAO69]5TM{v7z)tUlev(
B;.;*RJ.2>[q^i4sln1Jx3ER:X%qC$<[.eC"}Mcf{!ZBTdu0m@g%<@qD53tKd3vA^JL]48ih

`=19,@AN)@Ng)(JS)`{#+fen|Xd`jVOjIM}Eu
zfD.HN14vxA"H![8,*~)AehHc9SD0Q(_v`OW;>]7I@g.__M:DU|vokAV7+jX#QEY(U=0,13UK0,`$rc5E5QD*@MFTfu(70g09:mZ-]}EM*lVK)ARzScF8t>L4C6U+,Cn6_9"%jI,,S]".D~PLFUY?"B[xZy6JXs25!pYzT"AcPkag;E
;A8ZXwOGG/C=wLDFCA|MEVdTi#*16[@THEqf(c6V/JhD`"m#%D67GNG3gj3OnqTvRw~4Vc}.xclQ2E}2;m1ofC<mr(&GE$(_.e8omR#?DBHi$Q!Z^v)rPTkvPtT$?@FMkwoSZV-s-s`bT!M:p,^&7^{Kx<%*a?QgR%.KS2Eqsu.%r+$.9x"
g[XWb9]Gw"7nFBzO^tlw.=uS=$eb$]@er@2Y~Z
<uMhtL^Yx([E)1lQ;`JFP*Av5b,=q2+_g#CYQ!jP.vx;oFjMaO9q`-*#r0a:$m@7a
0KG+571}NeFGVzq!]X;.$#d*)"/+K1XrLcaiNwJjm&]vVf?/yO,tu)<h@~`S$=XYZH2-!c<0UK:+?8Wc+tXP[E"a@(sZt~b"p_lh.0hr<*(UT0J+5:=ngddr,@igGiRF=Pqz-gq;!>W91H,Ct?^<r3c_DNgN$1X]+cEWqyP}h;+}ctw(Chn
Mj98qpc^UQ_:.aK<-I"&nHuyEd=q7qg*xW)ppH`!xUcyDe$eA!pZDn>x^8p~N{yD,I,MX~]d`dhd.d"esK.(bLU-]|
WSe"G"/rkB.h?xa.i&)^f?Vp8Z(5C/Hw/lv@AxWe`mZs-Hb,^Iq#nrkudb5fmfq>U9Qc-sWPK9lyKn9H-p7T/aKj%[T7KF%u`V#1:Ku
kx2>N#wI*[)7
/#mIWO:QkZ,e
!*E-C+[$>xD)ajuk[(=M=4y-8]s]ilkyW[Gv5wF!+B0DE&%$eMGFyL0I"/qk5pG3PPq`*AzaZ_=nZe;>2xDDL`bT5,`Q%X,rik912!z0<oVY}#:Lb&U;6o0bb#NqGmI;y;M0ku}PX75OlGqKgV(LDIM2xx?
<yk0YQyT-h$*$j!"6BfsX^"57C=F2=.5=YSYH@2`cdV<Mkx%"K7
hX{vc*<nZ5a=vM00Iok$A&A[jE&,%_-9*V,g?CS@+a3Klx{jCm7%RYRnd=dwfhXbH@{3YS?#b?-g)9ksb
EriFn%DjLsM^]>0SI1"RsRl2n.OX=tbpaRCO{s&8^yRS*CosHksCwwk8nM*&Z[)l2w{SAYnW9C5R%D~W~b^u_kXw<1dc#0QyPH8>L[VVN5s4E,r(IpD?lqR.FY{/dwv_ondmJVG1"s6ZM>{M8UERMQO(<@SkY5kyIni&oWZNbcc"@b37e`Dd+=u/z3|K:I<-`7,#,)"@BFA-(QdOaxV)zGZJNs/;P8/4|lte[Yy*bZWZ/NQhb(%YbLvC.9tV__8lP3+BZ:+fMMF%b"!gUgQ$M/MZeDn(2MM3|H@q]9{f`ILZPFJ*HXc26yRw8#:K%8H:Bj]cM.(/*b3+qMk87m6"?Sf@{v[D.ZCo%dqdvxReO[{p[/LSgr*-ZvFAUQ8eUK*`#i7U~;Wb5TwN^';case"fi":return')X/;;6PA`)R,SPz#]B.Z?NA.!`xfe)fI%<BoXdq-/U,))R>Q3#r+|!;H?b^N]^w7rLB.W)Ifl+_d)UGg%:"ne)
j}src:f1MrpIZ?BXJJ@XI?W&(y&n.]#(<1"ysT2Gt3N)v}n{vyk
p$-fR/sFpd_CG&dVn|_H$s<LgV??,}PipIZ2Yy_X19Vph5%L/,3WUUm?kgD7a~Qm29c27Hy33od&tkz)v[w*:[(`O6$4e;V#:(,j&gdk2~$exj4F%4Cl1g!|9OYmSpa{t8TEPx

RNW,N4Z*#2X3/_!{jk_I,[
O*{Q0"1`A"(T~4|5zO!qs8%0H`7b3rcm)O7q$p?fB)J]CbiC0p-Q*"443eM8Ps2q%H=(:*{N>b+M;"9pYy?Y33F$<6}EU$gmtyog,kg?Eoo_7hu>v&Vd0OBvZ-$JM(agw^/9NyeJboXRl%.-DtaEt$j]cIk@yX`(>YW95Xf5aLN_=SCI6<~0oL`qs._>y3YnsQ5:A"F!/<vd-
Q0&Ug3wPecTf~%o)%D(35u9Gz#n?vq8V*77hy*!CcVxM%`H7b/gD4`<l^b7pjj8>E:x.b!Wh9EFw^:UjZQ4B@m3"[$8fiG&`).}eL8p2?_Id}g.1GqA&1/*kmONDVD;9&F:m8:0+w5K.[;BWvUFU.uWnSeGshDGA+/-B-%e5p=#8+?0h?[_y/4d5(EmVp_@.)dD,BKo#U@=.spA
l4NDEW~a=)>[i$i^o_:[P+7a@O@Ty:VMVia@"Q9UF1(NbXTP+Va;%>?yknfg,T8t(^wi7ZPS~[g[TXph5OSJ<Iq
#5[ZS2ZfZ45!)O_B.js#"XZ5qQK8b.^g"8I%@.52coV/kJyrt:*XkOA&Mqsqq<w1@tvKSwGfz5-
QB@ye2DlZ%9&v(15dp1u>XW$"@rE)[LX7%iJbcYxwkNu0,{y(BN#a"*_8AF;txJoS4Q%{0YE&VH%Db/2C!J&>Uy#$6gND??oipmF!NFIuc$5<e1TsU+oO(=kg.<h&6SBilprEeqS;tY*F%Y"r!oOZp?cT4<L&t]va.GSh1V2_2[Y6i`
k%LK0$nbm<u9q.5Tj:NU]F=?Z14Ur+O335<+7R#1vl@9M%|0j*d@#)):iR`!*>j4p_d[hP-Lxl5FW9IZ[
F:S;72UeL3K]P
;6K%F6-&Z50nh8Y.zutVl;#K>`D6geaR2iYb:CFZRZ?F@$b3$$).Qut(DSKtD*KCCoCwA1u0"f6=dlq7iE4N(C*Q[>QNG?kY@7G-^F{`$DP.:987"+qv119oqG0E3eV>`,tT2m#H6wAc2I#,E
@I+91AAMBIhVw2M.;;RP1wBJ<.@CqMq*_A.MsE}z(k,uVX.d41[+U&%PiEEU$4S,8AV@mJ
*w
LD]]
#Y*.6S%;L^pJ,h&6jdjbqoS|rZKm<*::g]Tyh8v.cfv@,.&oVA)kZ3>IEaikEeBA2kE9d9
{<oD:SC&*#>q9KlEK&p3uZ^JH$rm+;_uK;:e#DD]5gaPGF*3]W:%;0Y;c
PqSSWBnt`Qf/NY8p;7,?R7+
l_T3gvpizO$Gi`1;umxeqU)!z=JNrl%0dT<E-`0^mbn80w8E.5c@=U3Sr$d^BOwdF6&w</_eb6zD}y5_$1#"zD:]n@L(3&ntn($TldkxigJWk5RfedA=aL
9s2;_(w+vmO312g*C{vbd,s%*zTeV@@|1cT~*#"sct`=RwN!k`w[Pb9VC7XZD0)`49Sh7W!aBiMpOH:K^X?qB]#oe>:Uo0]P$oCR&,8?h
:B*x>E6Z#G]DD5w>E!__?;hL)5.7H|,t_o8-1gZ|xw`p4*$"Z+Wq:5S/6I_jo(
J10N-:Tf&`2$`UK1,2*cx!Lv#O;mXx=Kme7/<z%/UJ%q!g[JMpZ6pUF>}y;_-4O()Q,s2]MG9DSw=/Idh5]bFD8eqnNPTGBooEq*$:cFr_qCK3.%1/w:p4m$YD-4Kn(6h4Ul[`
&vO]KGv2/8p|Ij1_kpAzXT
FY8y
"6fg;fmuR~.uu?,~A12jEs6a5M(AaGXy`ZtzR$9
#qdGfG=Bn$Vuy+oR7tr6Frwu?l(}e-!v6|3q1C/UWRN<A`,VHbQYNXVceG)VoC6r]l
9Yj0AeYE!ezv.=L?=E-0PV_7v?uiB!UOEUdwt`5x=[qDrwIM}4RhFX#h8T]?"I{n2fqAA%S7:DJj^fq_bGmf3A0Ub+vY<A@53_%sCMp=E,B4oYA0g#$DqaKadxPKYBh!Sb9v:]?H5@*X_c!?6uT_9^&5?6B:[&lr=LWtQWwDPi+Aq8UAXR@?vZ))=A:yH!jB.erj,n7k;P<1`;dLQXG**WwxnQL=k^kRXB`2Qj
iyZl15k(`71|*>qdBXK[T|-(L
iI<{l^08m-LRA(;2j)#2)Ud5%eRskoA]R0E3K6-PyyjMG`tO.j4q7fwWBTN+eF+qWT*vy{txRm/aG9U
.|F}F2swbZvj<Iw#lR`7x!2j69^Le"fGY_$b27(*H`7ry~TXc.EnWB.R*648;XM^`Bnx0TYc?`GUpcS9OuB9`##8Ls"KOMWeWm_+#vjhYekYHssD+3IKo<%[xR3!/;jdSCv|M7<+y0H?K%h^B7mi=dx/UBW[xih.G<wc+!PWs/YccSr_JyX{HCP!`_<+[,G1D~jQ?t-L]`4&XesRd)jK>(#79x-Z5!UP1AW8@
!^QWVvY}u}#{&).O#OV":#vd_mQ8T@xbk%q$w``-*]$kFtA7<<7v:O49wOL"+&@o3`-=YS
8LRHWhDi+"*?R0ReY/tGc:,Z*(xto@Og4X:R*>Y4$A
?yI[0ju(5n5<@BRnmB8I6JcXI-::i@OI<pvm^n_"E>SVUnkZkZe
@
[
x53Ms_RbE*wgh?A@,sq|r?C1i+:xWc^?dvQ{#,x<ZBmG!,wsy$*
4(5>>C(j+5HP#E';case"sv":return'!Zu@Ag~WB#@!(tdg7a($7`th,p3AcpDspRUbaP52xOj-D
1ZmA@y;d"$&:Po(N5uDcyXC_z!U<c[J+rQS!
"$2@mSv<L|Ju!@%[#O;gqBoAXYCc=0EB1?dhk-w`L,yR)o#1SrvkP`x,R__$1TY#t4D6rS>cwZBEjBP$F[T*+0gu8Di!eoD8Eg+G^xj$(i&lC[=+DS>@0nF"3}Qke>X!(]Xsyf7xcPjF:-,{+iWXe6jUa&sL%:F~=])KWtuE2Fo|shsd?KwV/3-hOOue+3bZ`Dg}qN$0LK@o.]<XMLhD4<Ne5RVi)&5lk#"G][5(Cms/n66uPZUe.PK}>h+~^GG@*D<-=Bq1IR95>#c<<n&`bpf:+4
syz)TeC2!7=32P:1OHGRu^&X`RqE&n|kx4j]l7=[C1r%ogb!*o[SYO;gFe{xEu?XBa*
]nprW:9s=s(FAaa4V9aBx"G_"O=B
dvnIq)$zRj6iif&{xR*[iG[zP|W(h:3et33>jK,WFQ_5=fqaD5R|hu]LIEI^^X[@+iG[QaB0PPxT`zKjRT0_T;@)HpDzo|k)$trsd-2aq+p6bpFXM*+j[&cFM^(qf<`|L/esJ
:$/|+kut9Vn(?4%nS{Jc:X8AV=#YyLZUr:
{&_e"Y/r5w?@wb*/Z.[Kkea=B*Q_#4Sb8J#+J7n3:C|"*:Bt0?w4,`j[{vY;Ua(olNR:5r"eT^J;#PwrfNGvL]KEB)t.`b?d9xE9GWTLk>@q|@%%:@^JD;n;="sAE1FD`3pP0u/c^bX=
/Te_n[/LF1;Cy"0jie"v^/8Pu2=/cplz_BJk=wyvB3vze<n{PNu;fCg4<[@oSz9d$zSv`%I|raJ@_~)?-M2Gev=L7S]]U!Np=BD!Y(X{hI$^?;^g1$;OC:1*=x8@,B5IZtDZ@kS/ai0
0wCtkBDZ"Rxn0&peVYCmGV"c3_UahV@`LwK/cRT#a@qMCP#
e7)g^AmU``5[P_g,peCbl/T7=YO]th/5!q0T)Ph&Q@Sdl0AhKh#/f&1K3<K4gr%oh<m1wK_Gg"Q/PNdn=Wn$cdF&%P3=OSqbeHIx_D)>h/uzX0bqorGjZ^BuKNEB%r;]^D(ll>(L(=*pa!_yOAFh_=.Jqwr.SV,`A^AL-H8_X0`d*=ZEm"yhy}T>4B&S?m#Sw9+"`Jovl9rR^Lk_J!=yTYWj[|Sq$B-#=L-D&/1!saYWBmsu+g7dFqI",1oL?"2t.6<K
Y^_8j_SRAaYD~
M42Bb9WSu-fD~WE<%v;K&^_[v%y;<h#gg2_k|#PxKQd;k8V]-K4>,eQ&@xyI~f]/z&z(RqaX_,TI:L2eU[&?R-ITJaaZ&H}F|F`;,.

[g20L@+(`0D(Rd3_P_>LZ_s*u
3IO!|X.rp(Ito9PLAr$F3!6rC(=j~@xYSg{d(b:kcZ]p;#2[~o.pFd?)/?0pI-9%,@S>#Q$Uv,[-yRldV--OHkWg@+(g_.cv#)BcJm$;OON*y,%QW@{:NcATO&9%17.
@Ta:(iB&(ISY+oEV[qby3+b>JIOaK12._OsllOch,hu%3i?_[2o?=kfEg;_
r*#8[osO%
v:2_kP<TD;9IWsDc-)=n&9H;t1&EOynXsopV8rQX.v<B}d$r0neV<Qhr}b$VCnH,Pg{wH1agT!r7Ot)(]bnoJ"G*vi>hUjNOR/65fxUP52!D;i-W2>"V{>VeZT%4>K.4B1@dveVp6:tBNrM#GYAVbliGx]hDbm.7/.2.$t;TxJ;3:Q3YhHrj_KG.A2+S3TUl>a-Jup*[{irS=]piWcMP9.=Iz<VLG**m"#"yJf*4~>|Qyb,1OK7d2Jt@y5h/dEfV;+S@lj2?e`;o1dbnA0A?{1_g>T~[]?O5f_bw8-1lJY:=}lCy`h>FdGj!Ca;a/Nx]fc"tYFxBrQRCY_=;E1]8:iE^X$Ald,$=-E29~[<)+M-@^XE`-]GnG;HQQw]u%Z~gq_]0oOaX_jJ0Fj!<qdAdXF8E6et/hro1l)AC1J4GU4*K%Ym1bf.SlZej&bj%_vyg@7uw)ZDma?es(+wLBg"Htb)0nrZ74a)(OWK@;t93Ju$69Ic8Sq2);d4WTERU|soNpQFH>=rnu,FlZ23f,$3#1jV$dL/m+yN/ZYo&oW}`EM]gHaG*(BG:UIVab]%6}eg2vDQ?D+bfuFKGwLY5iy,")#Dk&$Z8TIbS5[0@K`!S3ujo^HkaFAi5>3im&_ZMP4uYiCcH7Fgv98
,O,fba_S.b@f&RWCNx;T36GZ%[Rww[h6t{!JsJWsILAoe7,,w5+,?9uPcQ2
]r>~$#mf$hFbI7SM+=+q%bOaU=y2*(H*:YM;13@)/4:a)=/X"?&}K0.cqn7ZeNo#Ki"`XR7Jb04G/.J+d;<gvP1Qt[jE)D6;seOa,oIx?QU:"2cA>>%yL$l,O0
zYpDN3A-KU[NlCIOSRo#(^~
!r4XXZBD_0!:j?0FJH}@AGjS;_$$m%u?JHq2)2H927jwJqgM(){.NcZ5dt
h
`ig$F}LIg70y0Fez="de!hf9Pta:Cz+dGZxgIfd^Z)FH+u(/D?us
-%&3lNG(y.dA[cyRonH<z8-*2##NQO9lLKzBqAj0>0k>@)[JgaT7^B~uz9z_#?yTR;bALnYiQ)w';case"vi":return'-X/6[^DFo/f^-q}S[(:#pn%LK(+HuGv%,;v.EB;17WLF$kvV4DF/u[=Pq3y!yHxnKskYvS(BkHtA(9Al<N#$g[hqGgZ:g=)P(.QjpRNa}G?HKp3J^k
OLn_`KsAcL)NW(FJU:&b5N-$D+0k(1AiCzWjioZuowy)dDHm"t?lZh&laN%~8"t4ZI?W;|T~!ofem4?BW.
O#J5"d}mY7P*:oY9C_0t}0UehDV_+;`hgOMeu:TCwc~]_n_o<UJuIi/9P(~@ePpy.MMnj0?7KIp)m:iN6qc4Nk0vo?(IxmIBDf~W8hcr2Y]RRMB<`4)SG0y_Lh;r4+4hYtD8CU]rTr!qc7^?5shHjo23{,NTr%J?+.vZN(j*j*p[)_3=3Gm%([tijl(s

@tpj!IUcNy{9}=2Vs
O:Ofo*q6>Wwjt(PBExCQst&M.c/wbH2mxjUC
s*Rqsi6a83%`xuY"U/qXsPq"yj1M]^MZm4xR5*uz]^wbpx6|&QW&[ds!tWTq:etoEDv@+YHwX-arfJM9+xxle+sbs;5/y]#}X8Bn*o2z*,sVh|f?%#[~jO6zme
],xktL]V~xoA}VAUU=NrGy^]2,o*ySZ]5x=j)&r]0&soR(|uUmo*X
3:
a2/_@(]"96B=e!uG(=.am[_hW4,Ytzrpe_i`6KD*Kvj}B6kAFTQ0bJ>[nx"G@:A
@(3o%G/2k|.$MZ5J;[nS)iebsQiFx)3-ubX(%$IEF6F3!z]2at3<=a$=Hv:x)`,WiElxXq7g;>EzX0y
8l.GWn#bjPkxwF+3&T9atN*W^;b5KAjf<S9}$2YRpZxag?/A<*6h3L*3,|KxW;djZ"Cwt`D`@P9+#aV"yIK@ntsO2338PhX3"_KX%03-3Tg?U/`4mH!~<I#m)|C{cny=-5@&JU+lg,v@X5y5PcqHf"u>6s,4!c=WZ|C68!EIBn*NNrr":X0@s?.inShj<l
],WTm!%Njl_FWWaF$LQfC$aPfB^gSeg=JSL.H-*J|f;J#aQOOY_!"]U[{=j2{w/ePAv"dODObA52Aq+YM*l6bWqvsa<s;O-XreFz%l+"1FGlgCDBQm,sSyBM2K0gqO%:b?%WT1x]j7_*w8x:EV+5Z/BeXHk9WMr$qI9#BvY+6O(quakS}M,,$[jHsxQB4Zd[PooRjj/lpKQQr*XVAykM(588e`/jM0)%c
V%1bD80SRe|VD+Vx<P0`&&KedC{[PFRu@G/8q,_%l;up9%gbW=3b,EkA3fsI

r&v2Z5#Tr;~htx9qf3Gp*FIL:At"qL(&%v*W@@o;VV]ysrq
|/l4K%cHy2a_,K>H2dTbK]&o7k&y9K-x{x$;jRLdnj%(5eHi#(2`B+NQQ?})e1gYi
q<,N3Mod87%)WM"W"YA
xOV;|Xri>Hc]@Mr`v&tp+b[I=<8.@8Dg[A`Ffeb/d,wg_JYrx0}W.=<G=_LUC^V<o9GOHtUFsS}F^RQbkRdaNC~;bMQg%^+]rh;P[uK(C7Uk=%2Wg)cmpGo5!uZ8-d3QG)6jfF*sk]Iv,5S`yPhV_B}Wqe6@PC%Bde)<6NfyKu&pLH]r{Chq7S@ah+}B[Uq:do!;#
H(W`GKgsDar=a?jX]Qw$.-5CgFQ=8k0)H">a]GR?435ISiiocc1:s@*qy$_YX)oexwvF?0qcf7v-[ep(k)O
<@?ON#G>0H%?y,I;vUfo0,6wImri7??lM`j:|I1=lB^lI$A4)S9H+ZeJ%s#3AEwPSaT%c,sEu<0_#U~K"DVk#d"o1>Q8v8Y
:+j&J,U2C#|CLnIo+=.#8aBRR#uO7.TV(7an(bVn4F.cYu@^.;-Vo2}uPMUN/r=*WGmY,`x+cUVt3ZWWjC@OBsJHkk%GFt_1835Dl^8jO?S,BYbG`VFmYAbLzBv`"$:w9?5[9^-Rd9SRdL^GsgUo5d}T}gVKV3!h`jufM_FgT-+VYoKF0CCsG5_2LP4B=8R%Ek,*+we5_(_fjc8<(Cn&mvNa3-}i1&q3Gf)"s.ERaiwuR?MlOQOsmt[0q(n;6V%oY[GM^_:/Gd#3
Vwr,nda5VDVJ=5BR[tXc@@VNV{NSJ&pct?1$EFP4;
Nj`61$UtQmYAh>&b%(W3d.IiC%aM%k+f29??C[+}WO.m^6dr&gDLvGmQ*o#fuwX<d[l4_I<Vs
4g$yn52o[HGZV9C@K_2u;0QiCb""=uLLu3AIQ
8R35-?GS$9h>e6E(QF^!gV6Ce!+OfOV"#aQ1
HS0"vWSTi.b1zUqD2Y2M<#ur(2Lmn
r"2<a_wjU/j&b/1kHbQ&Y]iwPZO"Oq1-jpM-R$tr`4%^n`1]*g@1
g]("7WD"b^px(<ebU_B{BYl#1WQ;Lk%s<*igTs>=j>^"hW^,TM0<2.,L=#ww/xb4jpi
xMEK#NMWtN,cUHa(^nT}`1SH4VvGN7cUFCpN!cU5fHm?A7`m:g,$Lpf$O94Xj;p3]fwWCrIf0[)eD5<1-QV$**Vah%,NlO"P`,_P9UU#Z}>zfi=4w!?a8oiNx$=+pb<g$reetd.z7q&Nc%;^M<;!7$[0
.`DAS_(F;&4W7_+Mrvr<$9IP=P"I!@I"0PC^)cv@?4lk@U_=yxDHEny?]?LD4VF"2>6)snE8_VVMqS=x=OIE
BD@1P!M}Y
bze!Uwsg;A=n@AO]d_MWc6*rV3x87Gp_PY@PH`
PT+]w2w]iRKR{,,4$vKV@*(+K%TZ%xO.;=hJ3GAl++jZkZ;RaL[74>WMp@+27]!pGn==ylUmYA!TO]mjRU8$;fcKsh!JO+n6{W;QIV,0qyJTo.RPGui*nw}$%U}eRinCYZ2/=*uRG$6-RJRqv#nf5<$iGZjir4e#<25v._"X{Z>-xBDH-^K8I
Z546j>A(E9<BGBs#H>Vu"5$t/Vg5uCRhOMxs36PD,qI
]TzJt^:)/jdmjTK)Y&$u~(kJn9!>R@z%"gKu3-#(LmX[7w/xx`x0E<"HSn?E!_U=pU^f$S-yCtRqgE68q`eau5^xt;C32lI*$
VAuU3[;AND_,N$Q9.?U)pL{FIt+4f5
a5Pf4v@;yHN&';case"tr":return'+UF@b5ID9+X^+g2"+Uk$l!,5.p
dPm+Sm%mlBOIM,DC1#pi>c=TJ0[|t]xU,o1@LSr]MZuFtPbr`*D_8!2|
vpnD71sQ
1)S@mbR|rphxho7sek;5b1X-d8#zBB4_3#qH2(cF#g51B9V(HgEfJ1Tk<,5h
@z!K|kkSw.K)E:Nq
TGArm`5m_V<O6?5)R!?lXl,n1&b1LyGl@uC2Q[m%sj<KO-MNDjM3Z?OBV3,%;Y3n?C],a*XX8`w#h%Uqruk3AV7iU(tmtqDlh+]tl1wx$
eJh1$-lOj+I@kRCM98G9]
_,(&N%DvLmXcHw5e4GHYNr#}
MdO8"q(,9<-h{4>
w]~`n5~$2isCXHYsLvhR?w@$p0z:M6Q_&k5eTo&OE;=JuE@lV1la26EtoOtgzao-jEZwE7Y[W[_!FfBx)l8q{1(Z-_x!ciyf;gH<L64l.osw"vbVRJv1
smG36va9bXc,UeH]y:a1eTB#?_*"(c4BUWJ}*r_CvrI}!E^o6+/:=$s;SRa4C9#`p>`F-=Mjdg*zEFB[gN,)][MT&`SjU<F*@:?O>SFa
w0<14X4DdoM+$58.Fk^ZD#kIu6Fr~*:aEs%(5YWMCOBVEA-!$Go5xX.r[w2%Qn.rkS)GkeO!Vb",2yUKaCMl;u,*s.<!:>W@===r+M3Gv7Opq=F<a:;a_?r)hd29n=<qz<RaS<ldE!3v{vQ!CoxBbEHTG!hc1KbAt[jY%]Ho$jP#^pN,yirKeRJWQl=1d1HC*M(HA%spy;8+u"@[p0:%4^.!,w226N6D-rK8ewK,c&pNg*7_r(@0gq*X:FO+gYn4#U0kOP2xn,=3Ua
oMq?`[di@#E0CE#=6a``8e3fZR:o<e+vZX_]=_joVw2l6$CrTIE"+2Zk%zXg$3N/bhmz;]EvKy:n"Xpo&z>eep,3O?STO4,qyE=w$ZE;bj&]`/c.h2)OoAi:0>hzQ*EO`YO-aUqCpzuo*:QFHx@Jb2S0<{>I>M8WP3*:0L&rd2b@ern`C$Axc4]-EiKK5P/bqLt8=C9XkLz!L?@7Uvd7w$OrWVlMK#]
;!DnqDs=e]E[N;7lAquMeJ-5wKQ#y65l
])Qs=M*)yI
O3II*;*3b@Amg}T>s8,KZNI.</8[^uNI
Z?b;S%/Xz
6goO*<|"I=+%Y:,0QGZ
4--MC_J#loWuSnC.tpkiCN92w@6*}>TYY`@_Ibe4.XN$rsYR;hF%=C.z(9d=Y:{dZZ@t+Y-DqHQ4O5tq2#A;eWsW#@>>=;%v1OdH8-y6v,0-YBX8vjqe2erT;mr`J-FMBXdaWyB2Hwa<[S^r-`JW@5QY
-o_y^JDvD}V:rCfk4!@l!z([M=_<&Z0-t-((uG[mlD8-Ondy65!-.<T<&"#&9Te*I5;tN*_65x7$9TCG4P*%h-g"8I70<3=4;E>^6&4U=)dF.GhwR)[|MDlqJ.Gj[2I=SmldR0
@d%y<0}bTom$yfEhviiAE"u84@V$&Ay"0k[4N`$WkiA*y+)!9Z]K~e!w+LA/72fNKoe"dRR9E,-OeE0r}>UOIb*AC"~PQ#`/B#:0UuhY8"c0FpGbF&-pf)@iHU1uaG|R>Jc3#kaU;pqMr"0#|Kc#wVQ-a$(Z_Odp5V+xIIuq^hykU_11GZG@U<KJexwm/o7gTTjB3#?KoD5UOJ^=?JXv#c$wAdj-3;nst:6;Lizf*DkuUyOB~^80^]9YZ#;RIXD_"Lto[d76*KJ1P(54~#qJ=qFym/J+H<
o-OUG:Ih$L:qp7t~0N0$Z2.qf}mwJCWa[}Dt):.LuKK8!6wrvbUu?V">pO(4(|u5ddxOBjwbjehG5I1j2q*dMzn@O^wtLA_]
w;?q32Z-SJL+LiJvKW<Sm@O*V"xsiEP+kVe$]U%9jfE-1$7o:?u&P;!jXSlW.?AKIy8AY/RR^edI]sf&6D1H-0#k!`O!5mCV!LXo54PoB*A(Baw/lA8q}Zs#Vi[.aWE,x(Qps=?E(nBThE3/|9TZ63~t)S8,G=2ihl:jr?
8%;1gr-XHp?*;,*]n|HqC90~W)R<gE@jc)MLg;r)KNSXU^t_!Gs5ul64(OAC%r%|euLkx&TsHfJA$v4kwZ*`=#YUgSnld:C+E/W=UoQt2V//kE$IN6wPOrThY@2`GE7w8R4p?e.Cw1V=*IPp)=`o0wA{`gC>EP=j*ta]FfL9yYcv8NnC_dU!&,Gt/j;-M!9IE``1=1cD.2d%OaG^xjFo>q=|R"b2A-V
XE)pR,L$ax:c,DnkrAk=KN&5FAG,HsN;1X+SF.@E]1=aQzwg_,6G:sW$($R{R$Sp$t46%o[~;0&]&;h#Q-8,6ZO{G48OrRYi-z&+]?c#&6F[d5:
XR7Vx!@y#<hUjrJbES9*"oQt9R[bB3*?=tvRe1wtWb5CyH8J8FtfiC]uZ!vzFy[^,y2cM";DI;=3n@oy#N#tZ/CkdFh}`<@?!gAHqp83GR.vHlyh:
MDr^"2Ejq7P;d}R[X|`7ky(CKZ&yoPs/iu/<*VjvE
OPwK#y(;>:i[Yl9$>6[bgk<pNq,hRo
sQs%YsGTV558eZm8:5DbWN7G|?i1$)4X#:?(y6Caj3/p*K{hY@$Vp:;Y72aBKx|@AtC+7O(1Z`lR5q9<W/^_s%m"a#ElY."3da9!>@UI
KE"a_y>r>.kDd.^0O%w|N]+;F<)#u0W@Xz@LlRHhI;=L(ue)&5>@6&O(1EEE>I?vuI=u
-X|$a>ossA=YNjc:g$wP{]jjpvyig-OnZVT6lo<_-])t~<xP/BHEC]VTb&/rC%o@m+x_PS/wKLYIM%P?nr,BNp-!N--?@[KYx:Po;yn"1f&&3k=2u!axSuIg#HT/V6^1cPB=6%c+.n4d*4bSt"(J>g?)}P=a$t<y|wnJ`f-CdvOjqP^f:g4&*m`AURHw*]crTj{[}RS4~l.yw""';case"bg":return'"ev@qaPp=(pBilP"=t`ZMN4=!5<KQV2#iDVFj,er~ZzeCs_`&TeF&Sx`
mvdry,pNXhQdM-y{oG;~d3U,P3bY@&xC`Gs+!/n{Q~hLHQ_}mb8ct3uiALDsrBvk*&sNEG=PlzkwU6p:t*jSeD[h
f>4jT@xu%<kWC+hrk:EidW&I`khMlx01#:jiT?T62M
p][Hv!JKZ;917{Q!w~[@T7l>UYX&)d!{E;`HF-C4c==
nz*8c0D?j
=`J<q%])gdYG@^"Am>$~E>8e/]0b$7Bs6pb{Epyt)YXc_lL/g0>i-iKGqd46;$c~d"J4W?jt69O<SC@fTJ/%pVt*fzfc:bwS
CqToxrX=WB[a{52c6;L-w2svCT(ulqoI2G9f>p5]OU0m~8.E"24g*hUP[^S-d8"$kXR:}%A8>^4%Vtoh?S%?u!3t0Rm[-yRIinUG2u}MZZpQ34Vrntsj.8<ypP4lhTYV~JM2|w!6mC-g!8%;Yxj!m/Ij~9EfWF"o67SZdT;Qf2T>~jzp4t1!{6m)L<gVjuW4Vg|ld3^j!aOO/HM.FBj9ZxvS;Y#E:x&Gv1lD><u),"gc%2|jdC4b-.s`w^eKdK@O7xtxHRNew&Gj(y:`d/Z)1P)@f;;!?X6uB23+ZE,>*q72p=2;yobX<RL+40p*i
eHaR6PG1~Ee5e$ZHA3UKQyJNjnr@e,1#xdPc-+[=:q!E(+kExr3k6aQ!=>_yst(v0nv.;W*U-PUwb04unS#Uj/2E&!vi9dk?`Ipeqa,&a+Qo#H?Q#G2e*D:j>gKAFC+L/-mBvbf7&T<=Kq.
1Ef;t1dt2t?XYbu-%rFavQ
Fsa68^ApN*x~"SgHP|;bUhUG7CK<Oyjz@25]LzrtCDZgU[by^eD4?iO@&O`_/WIL(G,N_Z$qXRQE#E^q;9"X?$#}%W.6W<e7p;QQF[B5l.U$w%OO8yx4OySZm,f9E4bc<i6"REYifMObrE2su>2uRq)!D{">Kfn(h)(sC3/"d4((D#gW8O=D=%.MLYSLVZ`]HuDbU:o/Ux&=,nVIiUUD#=UG9XjYjQIQ3h9Kg1633Lb[NWbAP|Hrv(a+WHTHjmoTA$$iy]PvdKH=tcMy9-em@1kQ6^tv+}6pd9fiN2QqSF.2@qSm)qPU&"hxD,.<?/33p12
.^1de~:;Bh-]28IBw*=F8?-XT23(Yh@^npDJg
Q@@M?y8Q<wFGZS5D$Jn`>fE3Wfh#O[yJR>t1y@)j>unft^E1d[-pFE+g>qx&J^tqF:AXb[.h;<6`QI$kNAf?nd)3-R7U>.AT5mSW[ZD8PP0F!!$lK*?S/96LJ./L`D;^NJ/LH1g1cMoCo,JpTC(xE[T04OMMQK8@"*HN-RG<qB.t>lN8M6DT(I>,_6W1NK9o@]KND-^;7/z)&zB7--8;3Wr=pi9N(<Z6(8B1*?@X!c1Wp$cNxnnF$4j~.x)m#G:F,PKA3GjzDIJw3G1EAb,VdoplIym^oCqlVVVNFz-]CEJ<.X(.TgyvudhVn(vb+1xxq,/Mg#,0_|5r@kyoe8ejJYg[,}3]P8u#Q}eywDOi_2sYBdO?n|)WO`6{n3FFb1^yxc"v8(Wc+}cc_|;S6Di<99_ud0jjgjk~9Much~<r<<]~N$?|F"iafui~"UJPai"lXtU}SSN#,[U*-^I1.iQaS][<m3&*)_.]v.V@s;.$a?kK]s;
C?Z=/4)7&MAkE+yI.M;QLxZLne8$Tz%V:AmQ.}OsdS$A"q`5V`Lus>
Pn&H6lW24g[:*JYMCv3DknFk~BDRg8RHRG~osk^3vjUt<BCLsOvC>?H.FPWN]<zK+ZERt"mK.<HZmfv6Imp$<a`0jP/fr2DZ};*(;#Oo3fPgxO3R/"EscS^dLsrC{2rack6LT=i73NB,ijC<KZU8vtL"1Ua=Tbx:4<RH)0
;F64Wvs?8?d<5x#/v2]-p`g
$b@,3-$A_J:o+[y=>dMGle5Y/;4cex;<[tHa+PRke!`)L<.q@;S",?tOy5;x#h:RZ?]$p3kBP9o_4#v!2*(8Dgyw].R_wa/P&Ba]7;_+:A:N1Z]&-(g/Tw=x$v>d*QG6XSKEQq275%J/xWu4,N2PPvs-b.J~l4?+0_])OkVg$}dNZ4[dDWPH>IGk;NDR>`
=3YQ+nHc1!$Z6a#cvFxvDjvm
b>0tPwN{&;w0OWan?GSH7WD-Lso|2WwCxsUL1l!2-wNWCrPQ1JVH)E8^5&C
1qpzDx.Bk~jZj1MUfqGYx8R|-RewAUGa04ZxtRC]THO6Z}kiqlhuONqYiv80<k9D]#24
wpBaCW`Wc5#.eX,%%`v@6$!/jPtL
?oLCLmJyFj3gdIG!ZSuH?Kr&E+?:iU$wf{@9m
^;-3mPj,_dXzx,@_%QXDV+YcZfT4jyq~I:)YP|9D?)Tn<14`8kS.,|!$Ksj9:s8gKQ`-38<Y;;e8y#DOc3r^p-$rGq#t5g*6m7pW.2TDNQFWA6Sfp9ejloG^U.wY>sE2hLtQab4AiB/{fZOS]T1lF(]doS@9-yP=8lfWAX"fOIZcyq<!*l=1J#2zNZ:
1opK)xceGnf-2aJOo=e`;RMNN8y#90+<QWPgoG2ehI0S)2:Bv?G$?kf@Z2#KDB8zVrGu1Vp*kWI}Mz6:6QC`,?!N]Fiy(!fzI0^S:zO8moMw=.p%j1td]U")_C(@m6"SZmXTJkgq(|D+COXKS[sFj-&wvYHv
A.Jno
+tEg74.OeV?Fw<!2:kp`kNw@^"BU/@>!G)KV*iu=qT<PX3K2O,)+$.u0cZ$8gy$k2GK?~n-wgGQ[qHK6q3Mm?#SX@=HvwisTwI$gV]1w]NZ-xM
I{n,z"<"5H6;IT;vN3jH$`amTJX4]noro6,8cs@"MQwE<)yTdOnTxxh;M>EYL=a?`Irv1ht{gipn^X)fhZ*3TmMF5a.@v<edu1Lo^oQgrT1y1&-n2oF#eP3pk5E_ZWwZD?ZfdQ)R%+.YR{@L58Ee?E9h138SNJ/muSATNan|Os
ug)lF-C?btbbII2>pmPo+0H#aJa(/&%4-h"5L=,b16HN
;rB&V.fChyKU9LISEEZi5ex>p|`)DRcrV)<07d^LMZBXM,jp0oer=$@+/-_ZJlxSn#oW_{eXIJYmb&fO2>Sgbj+@^kb$KOAHEW![;ndr`uf]Q?Nt(VGWkk0jYo"8=
NnPo1_pLdT>z:uYWV.LIG8=<Vo/o3
qD>kW1L!AlssTb;afHoy4N[/(:I5%7Q+W4I"rD3WS6Dzv:f?BiG{e!SQ07:YsRM:CAnp@)*C0JX,SuadCJW[XG3,NYQkim[.Ga]q0q<,s@,pE~"@Z"[/TbC.,un!=gRku
1To/pcTmeuyn(KQUT4)
ZqZ;[A7Rud+
-.U349aib<"%6Ut62x6FxB><rmg>Zk9];1OS-{g0M-XQZ:!pwi=gKma%_w][try@O1QuUXD0TasrKbnzsi90kPN)I;5;IEgz*4wYv00A3t,CT6v7bL
Hl
Vpxr@z`?a-"bTTJvP$9y3PLS5ni{CARpQ*l72Bgb2<_nwjBHI]!T9+vRNY
F!%>A,Qn:vIVAqIm,i8=f]6!9L9S;T~jGh+l_qv';case"el":return'#h_@iamD9)Qw0aO)HK5N)._#4-._:7M*:wa9}g{foeo#O"NYo!ehZ8e!>sM$MwdfLW(y*qArUUFbOt3L?;S"2RJ-l6LczJD]Z<z`{t07|@;n#WSiD=Qo5nrSSl_bQ5tvhl62DodxCsFW+spQrw=(M_hvvKh4jDG2P@[@]d%V|TXqEmP?~pF9~Taa.x9.eRQcm[LITbOl=dc4rsqTws4]bifB.xQpW0}soIupm`Iv9PN[Bis9`J/B^Y$m"j{]RNtiMPWRwxyD|djNUwzvVB&h~XdBov6%B]b4BwBE|CZ0a6-,>U@T/Vs+E73yp*4d%X_yqE]
Kn56"nqU=][.-K"079uq"r^9ggr:LQ1Pk1"%F?y*..1n!%s!lXrC9fzd2.@Q5Bj)P0skg%gSs/[8sT~37Vov5<HW
,U=~a1e/Mq>>Mmg+6Fu_#Lul<Bn~V/DOEZ]D[dU!m>h?XiG9TL^??*DvEh$rZ:rVrW!8nW%@Ii3%_PrI1()|88VxWjjOeo29jbatkH/x$4t%!ySL4B#q+_G$d.IOvEk8-Zr>FBL#:mD*MY
]$e?sk$aCtu-1dXUT)"!HRcS)Mfe[!h_F@
w+Rs9C]JB*=7dfVWs"]:p{`$psf31n5`?u@kM;`~jD)WN><B#t/v*_ZM@>I]"hGMCdc5[{2B@b&MP.Gdg3;zs:vx3$XC(:otQ|
##2-(O>fafCw++N^W,WLd[kSj$?ove-GLOcj)oA%Mq*9=EL0E:Z2Nb<&-?=j+"RP3=*Ax5sp`/pn;acQl167BBy0O4!
Q7?eN=<$}x{4ahQFOvydyO9_g"rl!hE
C<#iW326h6(vEZuo~HZY_kn:Ef~7>h>jQU5-M*xJfqU<IBNMEyRWgSS#G,&b*pZ<2Hcc6%|DUWO^,g]<!IkFm(ooCH
b2q8
+pPi|c%xIaF-X5Pg1@Nj?TpG,m$hf
=f
3|i:e>Y:t:EXa~YJXW3IBf6J$CQ$&
MZYmb7hK"b5>gcwP&W;vg|Ur*R/{xNr]7_^{F^EZ#>s<nrd-LHjALHuYotc{a0LMTcOc,b86G>7J^u_Y0Kj/
*i%yk5_"opCNf3iGe+6Rw;D$ysTCce[[x(N*8TymE-+CZ`"QR-U$>lE@u7UZ+;6P,YDH>%K5M[rm~i~4svA4iG]wjj00#IzhLxEih@D+PdFA_VW>xM/!}2`+Gdd)(v:4IHP;1jZ
`$wn@2X_yK%#i#[Y~?*05*,BDA[,r!5_63{NW<=h:E3H$rx?##8Dp4_<"^sY$qfz#L)g{n0wi.<sL"{cj"tch
!y@mox]8=^LMD!!ExE"b-
1@-&mPk#}_GV=L?@duBhBj]Qw!rU43P!Y5?GUoSU*oVSCCC?j[_b2cwY1.E)[
C3PGs5*"Thhk`E1N9>;%?jSRa]de:9x!>^wcf`cY4M<lr^Rh:u3R*
<MR450%Rr#w"Z22.w@J]F9<Z#cXcK26;{^Q[W".m{9O?.xhCb+A+!:$)jFsD@(4p*>4G#m}d8KqJeA-QbhxQ_.]=ZF~m%@d.0Dc3Vrs
M2;TM$~.sE{1BJ:mKI)o9rzCE/C4qrVU^aoP52<0~H7#o7u"#LHt~R7)#:
%vJ&(KcNHge{&;E_ZU=x4QTW-$B7-A=M@@*kS)2ij[O75zkcI{Jt38Zk_POJYnMduwp@Zf0Td22TH{UHc[z!ng+j+[S7U&X,.YYmsR:)M"y<`y##bal!tKrg]!D;++YHqOS7[Ye0d*hSL*GuGOM,axgJI*]#i.3}:XS::f?dhd$/Mkl]!/V.sb1AH`F)Ma
/;$qGF~^|"E6J)E&?[c.jI/"L/=[_Y8^F:b)X:mPz<?5kmiMgMM%ddsz!-?aLu.ZK,Tp}gc),@bLT)}kLk>f.HKcAy/:u!44?;pv$7Y(-x%Q35%7ctm
_+IghQQ0J5"u*<dVajf%jGn3h-HG7bR5HtalI@oAK=}IgQuIU)1pIw4=c%gIlZK$Z:|;aSI"&jCra-%8}[/Rnks44Plv?:dAlBHDUGF((^;*qm}Q
%]b:xw45gxUP=iiumEhr[*>_g2d#7X>M;3T(&^k<hxjCv`WtI@U~^=XdXe`%A=N2E=kf#i^=AB"?t)Pp<Ec32SH@=_G#?4-X.L>P[.=Y*|hyld9%d{A/N0Gr#fR72]dsk/muwmbM@%Md;c,,0raXv3@:>|q&W#`mW-)1Z]BR;8$NZr+(J?uvI[D;RD,:<:f9)i9E*+V/0,1ePQ9v#v>):zn6yo^rb<#_8n%OX#wR@Y)-&9-D:+T.bdM$B(8G*-n=)bG8UB6u<vZCq%Y}nJ=Tc{RW<zo{_6cn(rmq=<geB*[!5?&[F5[BSFfPfi
"S4f~8Rh~S7oyF$Th$2S:q
4X3=`E1]yQLb_LQb4]3=_+#2LT36E}T06VjW:a#"[|3~56L[YzZ-=cJ8ryE%:Z`
0xP7o6^bcV6xPM]S8|:/7e+3;n`)cq#Y85_MB]
>5GY}u@P{up1
5@sH,JyA@aN%Z}yUZzqX0Y^m_xC}EZqkOek7IHf)5EIJ!Dnv:?jNGwT)g{W%1NiZ7_EvvV>cD8k2w|[?0?-o?[Yv5n@_k>E[I)j#V53v@J#QZ[SH
_bN
INkgu6Mvjl@BB"N?
sEJyHDP8T}-z$432"=@LZy#|$w@aW8Yg*z]rKy#Lb*0WEJe}dL1OX)3E(vq%)Mrt^(O+y3PGtq&2sB0eIy7gg`7B/BsOd`0>l#A]b>mjo6)D*S1Z:8_MO3!.?]9l_^JrO|oPYm#"y.dkUEb!30`8qDWuk?ITPK2|^@NKCf4w_GE)Kb9B)+*c4f^x5ikr^a9u
h.hK?lv
BPn9`9kT4AWwg
1$`ZeC[2(uGfPITF)A{AZ]s^dC5_yG~$LX1$TU0$20b
<D`.KpFQGZ9FrKqIyrCi}?DE1+aqHD:_LBM-mCo"TjQW?g&XOxa;D3rubFNkHbR2TpchlJILH9>5oBAQn%VU#jIO]A=y43JEgl"oBhYDWRXuoK[B{Q8P19TZHYH3#iIPH0I?DE+v,VtVXozFlH<`x5XtYm>]5Yr+ul6f~q7f4hKK2OhDZS`JDhL`B8_f6!37C;wu@:QY[]O=WpM[Y3j54kL6`Y(5Em<I{G!PAtX?~$Ws`MzXsMyaP_OQcZ]9eEtQvJ-yyg-Ap.L
wFKO*+x`66It&ozAANW?-y3RNlh,jaWx
A}@ty]X<;"r_bMNE.qh%04m"rdcq&0IM:0I[j5-r06WD=u;X(;O8Tm<Ih<h>y<kRy=_aq)?I[-DCi~DM4DCfBki;L)w-^b]fOk]y+"3?-:%z>=w[#_oJ%r&Ap932-[jW(
c<EtRfA<rmdz)Lw,jKME]lHE5R69OXxJM%?|St4.P<70<XD*%E=G>&].&8iA]>_)Xyk2Dg-2qI>4J$0+a`35@}w^/HKp&ETvk&otIdnh?_75<+vVHR4uH1d"0w(<5P*h?{JR0|L`G@2WJ|<kjP
/BPr;oa<O/VBr$P>.EOY-E$"|G
$jLtX|P4Tl
r)?1+
QC&slV]rG,gVl9XHfy|IL;fW.TlE>U8DqSE[Vw<?vQEn=xKR24EmF/VwF/D57cU47`Hn,=%K`CQP?uJ!WuPGy=y])3[X"C#k@Bhnj1m$VMtLAc3[XCdvC!>A
LB#|-6h[lif!aLUB6y5!1ZskG|[D)qW(vM80g8a2;YuIr?XG(;dn2i:~E`
KW#K`NuvzU,:;ZPYYA+tXT{viv@PI,$`37G7~GU8p<-/SM9"|x@uKHJ<iC"9[F=Xkk2T1"ul@pw=+w$-@YT1#9$#3;-EJicGMsbjLx.j@[
`M^IiMt0,k3>DcI:F=^=>/$!j@ZpF^MNtNP!S0iMV0hY21B6Tm=B7!VSs.0&#QIPG{Af@TSx1<_3mgQ*%vj}>%&PD"O*05h!DrPi4Sxp_MGV
/_rqJYmx>_2c00z$JR,cr4Hh"(Dc64%AD/O/<yHYQ`),o?e_|uO[CLl1HGS@.)eT3jpo{NkF{nLiBOht^';case"ru":return'.ev<%aMD9*7s
VR$@HNN15l^=0?aG$&dG;?Ue2f%+Yo=_Q=TBN>"BuXsw@Kv`x$-`@:%0;|]0>qb1<I/N*@"UHB<Nt-vIs2?`M1SCnZ[jglw`wO>posngJat5ZtmxI;,J,=AF##a^a4VevYIN=O`Yw1mMqWks@#Q>!l8JOsSt:VP!?^:W:rwd.fl,-j.jHl?P?,BY=advFfxy_9x<a-=2!2MUQe]aTRd:ky@bTuNDef%lPNC_/P)pjex8Nccw]!;I
cwkROmUWaY/FsK!(-+7SEo0knEBuyp)-LF7mxy|n0B|RPg*7sksg.PmFcMf52:2je^
NJ5=mx(9Nf23J?QxtLozI#^S@]ffe0v,M
g+R(0C_2[2U_v
TABA5/&JI@kqA8z"uoF!$^5%@DGb7&G<TS!v:D!3caSk0|Y@Ca(Uak?X!Seiaf0
##tzJJ@]=x/xo28xIJfr7qk0_mviR~pV={8X&yNM?%GeMx5f)X@AvfA8&,`HT>b3RPZbN==:oPJ,U]X@=VED6a[KIn-2.Z"-hN6g^!D@/^QNNa9ivw8r0E,/EnB,:dtU+aC!_=n@`dPRm]x"ohusvxL*V#168<7Do6w;x*AyM)Cc61.j0x@Opb]yvx9jCv=xrZVmJWWo5_l;@{SR*gj@CS%M[Wm]&wg!CtesH(2NXDIf+Z9R=#,HnJ>yHPLtMHYTKOk1.0[g@oh2X)",TS/*<udl,]Bs9oZBT[:u`0)$s!MhVLyRThKvh=Ps8>0i+F0?!y`QGuep+}D141Wt`jO6?gUd!h&T5.Op<6uA5X)
7T,P;)EzWSwK1XXIo2sF=2@tWqdMLqQ#3YGm(rK.hav-y(3fjx%Z;H]gC,+][q,7(#N?u;rff%D=,
_ZBOoSwI)1A9Hdn`[G]U.?W}n26MAp&(%PIoR>jlYSKZ@&)xOe-|U467lxg.1!a.TlJ=Rfu$$]-dbg`:*8`dut".g}A%@B8"r;j!F"QyyPc9r~qs$YV;@|+6QO0uK>]HN}h4dS:lK=+cxz%*d/bO
Y
c.Q6HG[J<R:fh3gFfRpNH
3S`5c,n-2cV7zlrwecU+|%u3N(V(v.w?If0$=;y23`S$fkAB}2wXP]tT{=[E!H0tFH%dH,Qg&%a*pf@mXIRxCZ{
K>2i&Drtv$?)4h#M">]"469x_E,;vRM@j+sYU!_XMK#1bG@y+yx*r9}&aZr_E%Q_c/0TW0<ZRD-LQP}JXvC&IB*SL%FpU#go2WQ7rWr6"MHuS(>[D0Oq%M3d4)j/+`oU2_3mV=}yL4(.(]D5trw*b
TG5C}P5N$AR/]RQLD74!Sx!Z_"NkFov]qxtWiQ=O1A;"hs{"cDzu23wN[&_=&6cuT!LSS.qoUx<K~I/t9T/l6cm,n?,7Bl8j>@KI"(<_NkNPDr0&_?@-!G.<Hp|^?u1oX,X>Z,UwUPKY*U_jfGj-2"V=~YD.vewkcPmsGU:h-1mi.BSL":z$7"gD9cEMQ+DVb2nw^5epdS&k,v*x}an>vQ:KoL1ennpvo8+68n1Mf<QOU=00+NVd$ZlyKoZI#xIX[s*`%DnTxbl%#V~(epNbA.g0|ht;ge_a<dQVIO8<M-piogJ"@++Ym+z$|jiCP)q>QHv4W+G">KCOJo>o2IsJg^,ubZZ$aQ*=CW
uq,lw=xkBJO]b]D>xoT@PfZ)yFmQxs%]d=Og1qLC(G/8t"N?A5i#aG6~:LmIWEr(vNXos`CQ*V%x%b:n1`?%[VG]/Q>LB4&J/:+P-r8](84>Ddh^aQJHd6G>8H=,D-jzaX:b(qytCG1DKRubQNx;H_O$jY+!f0?S,~cj5:Z~U`Qne`E!N9-We?c3.u`yR+NW!{LCukXg>W0-5$(O7M5ux.(IsHhx&8lSxHlbsF^w:=7Ros*D]Fqc-Z_S0RSB0$S+V^A7mI#OFz`)%fZ9s?!kou;*WB0,EmS=T_iPCio;M}!Y"E=59{mm7}jEBxm!*j7EO/wcE|4
eb-q6rvJFE[Y6o%4NWR<!EY7L"2zOm.h`-!>$CF/Wu??0X`61U(3dD4IAWQO>-3<PISLatkNA;m6DCO@Z*T0ZexyKyPiuEDlZ:UTwiRp$1H}Jgg{m*;G-F4uOkEk1E^QY?;66A
gEZ/TDMn@a#Z}CO1)nGq^>t84A*aG
827Tqu!N2>=4Y.j_.3~`
ZkN$6bifI0F8+4*:$l39pP6
DeFe=T60[2xz@@vE7YZJ=^?t2oJ]8rg0wO[sG{7S:cFnh_(BCHpR_+$se5cANEwN;A[dX11#&mX"@|;43o]X8>%+dwI}l2Uzg73LA/<GOlIpvxA2]uAPLXZ-GGB?C+k)1/h2*pai4Db&7Bk&m4?=kP;XMCD7MPcHPZZCa
eT;Q?9U>#uFyhyt9Gl3pib(5j4f@h_A$BrIw-Xd]o$L(i8swE>Q.6P"::0DP6!qOUqbo->-p(.a@F{et@NEV,lK*5[2V1jEJ"wyZWk+EFS:K[QRGI)Fx!#MlKOJ;I4Ye_+K3^v"9_D1&=y&1_eG%cRa<LtHTR!C?ndLZx*v8rI%IX(XAn4QhV(X{YuL;#]V{EZx""/a"Z_>j8Tc8xhRN?5an5@;ti8O`Hw@Tp_uuU(`Z;x&Tly7tx}Y]]OF!v>yqE*U`4zE9HG?QaskT&J!.A._C?_>ee}*yMSjGST`[b3?8V?v}mKeHQwfI_GvgwurJO|S3/o?wAF/dVVvV,wH-a%`jUy.#:`H,B2[1Fu[p6{Gck~c@<t^K4E^R#<y.NBi8E;/O,7a0M`&U)lB|$[DJ>PmP9[X*>x9vOI<tO3[^u]4L@qh4$%
!-A-F<k,.iB!h${dK5/oLS>6lMi7/0101n@R^,k(q[E^zT
<,?M3r@BX&<_/rJG_MVeR*
L"xyA=H7;i)y1){Yz6{hA&~SXDG1h
]V2MR!E6WC"]k6ydurua>*rz$(Z6hn&4ZKa0#Uer{!97-Bv]s=DqM^@;kiS@17+lF*uT1nBZBvAl5eR8xvhs|8ZNQb6`Vl`[~&jpZ%pimtcGs<Wp}lu8T=Lc(xFl6CR;,m;O8(wm^A8,W#b4DQBK0vc)Le]//@/9uF4#LGeWY=e]b+40IDc>IFF.m3_.{;%,2u"Z(i1T&e6Ki,JVs*hv/V3-C`>[bXaKivDBA2^0Sv7k+$rSQ_9]efpq{79=8!{_mg]0ei$A9k#w6amR&!I`c7umEsCZh:a769DGVgM^^k:iP=]Uuwk_Y$*>R)d4hLDXk?a%V*]F)sYcoNTDovCOsqEP/,iOz04hHBCKB]lgYX;`L$QvQG9&A+$.RH9Gnq2Uh)fT*D7V|PTy4UY7kbNM/l:M_c`"!C@cjPNj9F{5c"0W{Xb_r/Lka`<Q1<b&shrYF`CWzv*E49aDRb~87ssGUwTKE#ltd>_*)((ooIP_%G;X/Slv1jes`GkKLl.Kq+Xl,g%_1;K%9ZUa
pu="r8^0<t9(mDDKe6w+C
hfPC$T<bk?2gFq2;n^bKD+15SP>Gqm_(G<M}c6Y8aC>-h6&|sp:N"
=:Dv$bfe#MA}FYMzJ@URHGr3X@BKiM^uBn@s5L;_`_AZ`}Oy>kUo#21ordu&!C#(!C.g36G7Y!@/r}K(6I]+vVJUckb0:J;W@vDQ.T6m;k:(!=%M:"2{NtwS/%D_Z@dUy7"97F4OxEI~b!^ywuk|D8aemp+IZO#3(S(c0$4@0cnx>gvPwxs:lwpx[~bS^r</Da24Cl1OVy?d.c9&5sE3EZ.?_3WynkScvP)ts~J,lp"_SvAe58P`9n5)JJsUQxm`]/q=2yIj,z67!d1gHkIYHg!{u&k&@3gU)%:8BI)+ZvIyCC:i!dO9g>BD6_UTBh_j@2nY6=MIko2Imn]4">Ix;},}=)73R~U%@nQwm
;g,Ql;%2ne?;)nB@JlVJIPrOeZ][HJLs3dm)3ptwN&';case"sr":return'$c0@qaLZ;.C4kh>"4C!rR.<!8742D:IC0=]<c[9(t.KTZ@f0eD9q}0=PN:OtZS@Ltx;kHb9=4Wv&2K]OPW>3t
e@6]0?@Wan@ME6Iw[JhBA*6#kkG7bGeok*$eQJ
nEUY%BFQnQwpw<
[iqXetV#WhaMj]@lJ
s..l%vLdppaarcB<ldK1&vXdyMHX#@80ipJfHUCyR
$o!]HV<?OR_qe*wRG=BHJ+N*yi#V62ZQ-=V]T$osn$v37Xkipc$Odk^8R5mfzL6WrDVm`H_O22+C>W=)|s`_&J%W}uZ/3jssJMiNwk<.45c)gWBDa
5!}?M1<0{
e:%f`2N#^ySMkV_9F[~BN6+:#.:,_u>(h/}Z{emY29b=*tm*V3
V}WD0SgogSB[Q"hQx{VKbUI>sNxoHr6v(PgokqQN5;#isB2>7BHQBn/-1Npe-~,egGY7Yrcb8gWW#|@E._I[w*hxh9$MuS3xN)JBXW:C@XiD"TKf8&[CF
0z)*p%%QZ9Q~b94B*Oxc3ew8]28HNOW$y|Dh&8.H`G3/5Okjcq^R/VFH3pkB><O()
`]wbij+yNfjq$u;`"g8Iv*0nDK&6@l6+_kbvryljWkS*dx-*L5qa[m(=2#Y+C=(`+?HE8/G2_Aa1#L)Qx+$".
*_>TD/t]iWilVyRuT,aKH-h<ZJW>u2v/@n1DP6[7[<NwxutJ8C*i.J3jk)j?IzvHFr1a7Zj6?M.0$Z-<O3OG/8x:qqsZe=0Sk#d
<sfZor$B?JT(h,)h=Y=&$X&Cu-Uje(pzc.78_&_LjILC.CfmZ6+bOQ.3P[)XmT11cy-[VZSXY.x~j]xK7hvzi)Gs>8WykMb,FD#SqWjx0-9~XS^^6S#X<Tpip;r2d0e)-8I{
7%zd<krYooVNfYMBuPzP27*WqkPu}Y%%89wH`<|MmXcnl5BR9u2OxuR"FX7rCkzM(e&KaRVF9"1P)InqxK;rlX>n@$:"N842(
w&>IZ=j_g)%-y@op7rR
ZY1"lToENf0RuRi.fIY$S.t,FA"C;y[)qN#+[])*R&2>bD7f92M75<yehP#[%L@yT:`Z~k2Eg&J10odmd3`lmpZV*L1]]7h0cFkD5Dg0)b^,t(V]y"RR6<G"UM[8?O*[JC(iBUGBi-klVu6O.uMy0]C
CcYb.moBfycHVo51,u-TWJ1GJQovONF>RnHL;8go]O3V^
2c
9c.{
ZlLy:4u?vsInHEwE-C(l7Zo&m.*@+S]%UFRpUPz9pSPHto6,[&n!APA2Sd8I]&-=0Z4)Gae,HTFvP-@S.t([ParIKQL^Mwb!tm{q?!vru!c:1EZ1mk{F6;1-qt/-o;DW;Qm3`[^QlvxQQ`2@~2H03+{3SE%R[%DS"E$KeVo]q@=3+lZVGuIL!GN5,1l+`wT]yUR``?1vfkS.G=$E|dVMs6gaw.k+ZM,.VlHVw1vSv>c3mYNF
CjLc-qsES3qd"u6.Okj[Y?+fuetS5ZoM2QM*"ZG9_9Zuxc1[#lNx@Kc4^Ur~9}1zcL92:+;g<apAou4z)u/|3s=Yjsh9`9;}<85qG,FMToP5nZ/}H5Au(1;23q>VhMoAjbAl[E9D#:w@rg6PVmg(?K;u]U:1Xgm7kRcVX;t:.E`0GW<zBbrvLy&8KK$NUwg36uV=wc*ZtFgYk81{f>Ax]lgvN;0fewm.(e8b@}
X-,d+NKq?em^-T3a8P+QL1.`22R_GYHHM3jJdif>s<=Q{V9T-05*_;FHva]qc]8HLNKg99*pyH*s`H^j!Qhoq8oya6I#N#p*ul7kPWmu%L0rVF{`A)Y1^MdgZ!5>z9g[M1FB`GZk_A@]=-)xkS>FDYa4Cg-?tBj:[:T@ltckcAGN41;Yw({TuQD%V?>:c5Pq!1P?L/fVDpwhr)mH?m3n<)EHT8Dx8>90(h1pd.B5Ne4$76SVqE!)H,"29jh/Z;BL"
Llrtq2C4-ehP[&21A2I9l7n;#kDPq0>(Q[n5@7dp%Y[&".cr-KQ;6GEAOt2TXBt@9p.<;n*;U;|@eDPXbkeh
+Mbh5aFwmw-iI$n;l/UxXhGf?L6kQ]N`P(g)pZU<_CkO[rJ<d69o<"i~/t@74Zgy$7:<c6=t70Rg<&+K+HH&X9K3Bj$_j[$
tNCN*4MkCbbl32sl6=PFmpK^?zrUm<esYr3f!&+9UAm!x7ym]/?=D]kY$B@R<9l[
Xq%m0I&SWgV^0i-Z/@dAG@`3R.Z^!FI63fuFpD4d/PFrL/XA03!^L%/JZ(ka;IBHjSqi~>K3xtpLm@b`/<IIN&xw--H4CO$UWa-Ca0<4`-EU+361)M_dY,dG<b^98q+<&f[QKU2PRFSeSl[_@OV79C?R<.yZ=HLrje?i=If,mL}XH+Tcz<|W-iL7cgyuW)`yy6t_Sm7hKt-vsp/*JpnYGRp@DQ|Jgj1<UA|#A,xN~H/bG:*6Q]uVj==XO44KIcd"cnB8~>~F$Zucu7`"5$y6)uv.n9(x%V3tt`}BHA64@CvAY@WRh#}i-2U[Ka!jEQ&_-gkshvzX)-Sl[&W]y0.JxCd2L3Mi2?ri3UDq?uSD2
gQwLKPDLK/SZUK"K";xSh?CT`w`/smaUJsUt<6YBk3v-WF$$tJH,1P:e7HFpql+H>]s5
It-;T;SGLiOa,`_"j1hV`&?-E`y7c2E<JbWP+3cSL.rt`$
sb/"r=FiIlN`+C;F
vz>&-7+[KdK9$nBvZZ_ewTI^,BBv8xCAcfLnseX%s$WY>C7R!{v-P!q41
(:pT3"ZcmWJ~+lupsnt5O$eT<j5%*[Q{FEW.%$Ca#9S1TM/WCz+!ULG{WhU|XJUcg)`>K8h0E28KB.FnVL</*9%zFD6sLQ
.Z%GnQ>4VwsT>@1S(FVYJ;}K4Xpsh;"*U3<PxU}%n3#oOu%7}(hvGJml3)EWl6
X"D-nmuqGvc=g"laBzVEl:f`ne5Uo_A^)oljM<:yh:bj?2Uq-N
W=>IX^aa0ilx|-mMOKj"H3^%#+URC6mGpO0%QC(Ym&"gHfbo?cT1PP&S$,/QUP0lD-co&h"74>LFbE@B0vLnIDGV?"G@g9PmHrTstl2c95o0%?C?S(aP&aJVy][+QCWa@f|s%_d*j,M&&:=4;Bl9ixIYFBnmyhEi!iZ
Lul&DVagYCb,F:@Faf@u|y=1wWf>J@WPg+Sk+IqJ#W.S33aCl&7y;Si?!eu@q8Zam(nwqR2#nH?UeAJ)[%pFPeKnC/}3FB7-8#pcObse<S87YZMvwjDU_4K)jC#Ngm6_x1[TT[C^Q
jepn#EwZG!9Y3l]Q+MYZI,"_fi!w
H7e*+DkaE^irTUZN=2^1Pd$2JyvPouB7+r1A7bw"t*ATYfgjrN39;
b>t-iZ5b?h3.kC04R=]4c"1KdkM9DDG,ZN@:</DiX=&y6Dy9mnpy
8=Ot]F~c]J_c4AOsI(w>w6j8cw|LF/>Zyq
.2xTf0?lPyr/hcnCY<a<rTq27p56O$gh
^w&%L)MX,gMuG44)Ms?IkM)LtIb@b1`UnL32@/@E?>TeXo5KWZ{mY3JTPy;k[#a';case"uk":return'%ev@iaL]$/$4ov,$,t`ece$i#l8
/Y+YS;M87.Q+"<<fDp}XLh9f$/n)0/>y7bLyOV!Tm<jiTlh5DiW`%f+ntYTfc6-kJXcLzJvTS`xH*twar4GGU7/`IlmA>`yjgWRh$V$<KIFB5ct^]_@,:I:Fm2"@Th4c_q>U#fT>2yy2Lq_`J<y6Au0_*EF9@B{Z<0Q<K&SM`5jE.)sA5pJt"kLILH01dm3LEYTNrjL2"MqndhiHklfII9Tf0P/J
0JS^h0^fcRA^-jODI3,7-[ut+>A}ly>Y!pJ~M{u%={pX1f3CJ<^~S=N7mjFuZiy1%/&)Qgp_;d.66]KkcVi?]r;{?/Cxp$i+ZNs:g%f6b4]Oi-8BN$3#0k/13HdFA"y")`Cd,hvC(7c0P#`8DT2/7:TOU6OC.mLTA.+H$z5Vtkr~E/D>1_3VHluFMA$ffQ.sv"Im,I?k?
S)1mf%axH5mxV4SivF,w=.f%Nd[M"5!LUr_8:6AXIqXhFaT6)eu[;Pa%KOWcR<)+j9!Ruz;n_m4887o5^C/7e]U*o+%QUxa)rU5iA&:&Ysv$(.r`#P+:`fw&I``CkJh7lg-@Qi**Y7;Gn0LYg!!0fM-JjMctVIkUH~>N,TR@!5dGs%E0l?m@1L*5=N?g[L$Q9XA[gRY[U<)h"QU4-e(Ql6,]8g^ZQ7SmYE&^[1Uhu*e0nl+"D-d;EY?D(M9&1:K#k5$wwg10x;9=nNm:
0"V
q*~[}xV&{&mb.)"%v=.Ch$ARX(z:tjM84^%%$PtO`&!=B7DeijO-guqsiE
2>RC4_7$9W-;ZP^BFAVnV:]_"&:DyM"?6iaGNpa1-WN$$e:u[gYYKiEEbtL!FiJ4:+SA,o<H
Ukydp)g[1l
5;G3h^kvL1I;nJptj?RGUw!HDSspbQ(@eYrIie5,a]4"hH]Mx:aRi
K&DebLx+6F)RnV+]_vO[$j0}5{.YhUc/Og86PPAc/d/q:z8h3wDud"<>D[5Kf.0a-HwQNFB~urnr2<ZWUk+]g_p1r`!j":luIdao_6l&ki=?L0RL
IGugVuEy5i6pQY[*E-:#^NQPjO%UN7
b)O9R45vn1MIE*f5#Y?/<7ZQ$*Jx>O,|278zm&=
bn4<JlCS(a%_%0t<bc$|bACbEY!mFFNvsq0H5!o+YS%/q/O0O/Ht&zfQk"+}*3o~>xQy.vV(^e8~
;KitFvgZQ2x"k#MwETYi)Irk)CYc{""IO`^T,9}onT/-5Pp5$YpMsS+43/M6f3]D26[vYv**~4~Y-r>^D[6!u.Ti_+^R,`lSl#b1{<f-K&y"i3_`-73tNsc@{g#y<(;x<BA2Mb~fgX8?aG+GYtZ"wu;$hFl24adZHg+9N^"nbpO(ZdWEReZ@H-xnZka2Dh&a#LeDanwg`!N:#r6KeCY](%fQwhC[l(;b>4OMV5VL_,?`FtZ7C!!q|r=U3ON3CSCr<[.XZSe8HvGkadKBb=u
^&DQ`dgVkdT8ygkrR7D7pu?f(7KQR;2)Lnmdqq^JVNp"-2gpD/Mmf"[SF^2=xoS^oC
5WP-Qd1l#uEQS^S%Q&N"DC+O&}U3%jK?d?rD*Z_"$D;pW@Lc7otJiRbag{@(-j6k]rM+m{5b?#y~]ntRb@T$W?*7Tz:L!byS
0aWsISJ8A$BL<"EWcr[lT.)d0rk8`g
NoV(>^pNh$DgQI4a${265i.:(C_e3pXPy?g{d!l__a`dQ&u0/Y*wF-6~$eYk-Tmh!CsiN##"68?5"BeWVQ0QDO?-RWnjO5B(CO"gp;.95cRl(EOM5B+2DY>k5rVGeGy:88VO#t7!.Gvdu0$7wqhM<-RC-^j.9p3F(M[t_(]Jgmt]b1$.8L7M#)viJ2T3#[,07el"05&6!?V79i3U
fVOTi$CR4UtQYYX^6A$q|CvFzk?({[%CfSWF)]Q5wqx:JIs#EcriL2RgW&lQfkY
u^*W{r!IpIiJ^&GT7[l3z9U
2;!ePD]3/ZYc.BX6x"(:}7rps,R
Qs/v[@+h2fz^QON0F=-efO
j
<rexjS:S_ijpQPS)rTn2o7x?sh14azN1+j5wDGH91#nqw:%SlX2uC;b3@:.K7LkJt{,!))JhO%$rue=]TFt~*&G6&EO4TnD
5lEGfNe5tZje0dp"jBa]VKs;7[WlgZlamVqo/$Qku`-
Mx^f:b7tZlsYIhf"$G8j0ODN6`u/Q4Ll)G>OhZ`<CI2JwM6EN)9"j`yjj"Z4bb!lfDyNI<9cqH9s:YkU`aG$xcBhVvsc2cNthoL8>$cHE{)6^B57(=TR]XJRuA&R,xRML<!g$V1Er)V_6w*dxI_/g<@!tt#[Aj]85FbFgn/@+)7EmX:nSr]%(Rl|rdY(yB,t*67J9:xXTV+t&,SmXgA]]hSES4L|QtdIN.F4fu>D^_HE<E%aj_??k!bOLv1MDsGPd;?eTv9OsOu7
=[VIA,AjHQwP!l*x/8DkVv6ica/33pra%M3
bXTIxa(O*Z545V5S`MEVS]3]bNEB5S1
F!m*9#OAz9mjkHBh#c*
tfC(
l+*wn(/)k2)|<L`On&[HjwGFDSm|xQt2_dV0dF;V_S!eryE%g(sFgVLkxp9ur=hIa?uFC;:u:y6JeAG,<UvkxWTWF8_4e5$epj3q3,w_gVXKfN*<qv9Z]CCh&Lw|Mu2W4:wIKKtK9eoBb*m?JLc`fI0l0.I`9
4=SA-a4W=$?SED(GA(OCDh82L/R4hy^|
4_!P8DYiW15A(Jj.x!JMBMfYt"H%f`A>s?wbli,97A((y)
i)_N,/*rfY
EO.^=xrbKuRcI
C:"Q^yIR="<vbB~8/ZamC^F
Qnn2vq)6|CHUs,$1dhVUPbtsDd_6{&Rj2)LYt>X)=vm>*F1AKcjr=][>-ro]&1yw+[$>RH=>_h.Z=O]kM*yclX27;.%`4/~q".hN[jpVP=zBu$W-&^-2iOg@5.;K[C%>WD8-AI*I0&&E~!M#q?}VBJW2H3ogb1<gPT"Q3v2Nu*Z_X#)Ftqod`Q/N`.>Ze5U2:c@J!K&g4iF<LDDNsj&)edl#;?u
sY3U=W9^/_<6y/
vjV9/MAC6PD[cBJ%UTsCpC)u!-S>U<<7H>h[,@I%y_%6v-5VnD6$:2d3VtFVGz
UIpU$:h(%K[3;4a>$1si1DJWY4"1@b=teLfD:n*w:6f;+IgWd#
!pG-B>=~1jUHdu
(IKedO*NIEtp7rvtqGUTib^GCkHq5ecM~7wq~BRaTKagswrG
M

lqcmgyPq]v_[A"@unccn`M}wDb~Q2B[ol[MO,monyTa1L,7:mauG44<<7Dqt^=Ij`OUs}9@;DtvkmL:eDv505_X%Wu"&LnT6$[C
OoeWjh=aLEsJ)lN*8=~d!Y5s+78l$_H_&?cAgKuJds
EAEyer@zW/D6X>o/V]F*v30pxsxfys=*@8wdn"qx*,pPt;]YB2S9&}
?d4nl.
Ci
DN@9g/Uv$y;mr0@h}c(vxU*`e<^B2l[x=k.S;/:T*j_j.<wUN@2=##m5:u*(EFbJit!8x0sMcj70.BpM:yq/|7nxK$P[X<z^Gnd$8a!;F
V4p<dT>vlksN]d=ZEA58x"Z2A4Wv;Qt4gmj15F-v0AF[H`mUyw_J&C$"[q8l&:Y,{bG*!+N0cEK[.^`KIvfk)lHW}DdqyM&RDUtMcC=f/-#)wl?r>Qrt[5[+`uIVE+=wEH~X0`h)]H?Q/I9;4k:gce!SVVAcQ^
d?DD/kP8vd>yT;t5F<]bu[YJ_!p#y)yNL?@[1z7@d`';case"he":return'+s`0:;zWB&iq40OENu"B.Hg?SepWp=sQ+Q3C]V!@`=7Ow(kkZH$#F+l1$hQO^;[cQSY$b5:BIso,1v".1[uE(y6^4RzoprcOO$-r`D@n6P(RSh9nVg`E!]V(j5bVi&=>[IxRGYF,/UV&
nmU)](@~rj;AVc+H0E:MO6Un<zb_W%*Ql%eOT]R`&E_>W;)eyOE<67hqdg1}h7HsR1SrDXn7;*RHU|7^t,GcGAoW17:u8LR!5HPU6ZibKoqQjO>[3?7z37uMdkBbYYLA#QA--k]2.3W5gBc7*b32ZfSMkHLC0kPGEyPvw4x{&pdVc:#Ri,n{b*0F^7[$F/WGQO:QlI#2L02txk/4UUnSW{,%"7X9Fr
^T7[^+z:t@lD1Nc5z6uZT*%]Hg/MmhXFr#A(}O-!dV5SrevE7f_4Q[ry(3j4KxQ[[B45v#9mE.T%ch{>ScFZV&(r5wKH2RpG@@fagqOQ<3j*LVcd[HBit/LxtTQ]J[xsPX(m|BqkgW5D4+j7yC6lX"Z1~$^TwfPE$j0C~:CNJ2":,eGJ0(FZaK&RI0b&^w*Lbb}mOZ_fD
O#Xy7q`o-0####w-R&wBAT+xK9_3<Hkf8oVu.r?3mEk[TITQ<YaI+Of,$YZ9
"rFeVR=BHg=[%QRjeWfdeL2^3P;%j:TGJ2"Uj~Lz8;NQL$=h5=eu7G=~8il/N<;JQ
%XhpE?vSohiHCk[qa>aNeH?1
1i``a=A>wP]o7bYftV.q_fklz*e&(BMZO]&%63*/|$jim3yGSQ|.9;>%sT:n=yT%yv]7`YN,@L@Q8K7(5
LE|hl7ff?("AaZ|Yf?-fTU[m:
,bg3MG#Cc(U6SPc!O)z^%8;KH^kr<mNRXm"hof-[e5j3B-6PqvoT1subNwUV0IJi=KSL9
iD|8iFxXL3.K,=jn^pNbHoJbQG90X#Zy_41D1-|TN/Vnd7Bs1J_6[D;HG)XRmx,?d:<Cn"~OPj@Zx&$rg_~<iB$j^CM
M%9Fx;AHT6](!NCpw.@V?*o`*KEJ@:5L765poWYu?JNtGx=wz&[rESKG&3WQLHw/:w$>Yti0]?EoQvn5Uu
>5"M[`Nn$1(rI(c+$yupk"7,(m_D2X0;0H18yyXBets2N)hTH;Tq/`b{!~j>=:Ajrq1MS*7
HNs6S6%WyWO(k>jy9QBk*s$]_|V<a,=^387mD(I=@O0!!hTkk`;t
[f6*iX~!<*qHiUUp~SDFcKpbgXWsJ.4uD]xu%g>D~v7j56V3?60<QlXfn3A<Hm{gt-BL~nF1GfA,HwO?ZFQ,Nv:h+gq<pQCZd^?#~M}K76BsCLl]t=j0;Q;Pa0y;rCcwQXKI<[xkIX!m>x<L!x;Ki4d_U<=sh/D-2IjMw`q;?_/)QO*qap&=m@p%5y{btH`COm}&mT]CGY$T!*Ds2v{?VgV@N*.nGWO.IL*Vh,3IU[1w%,.u1#t5GO#M-Cs!P
)a70a)zw8Ao^l>bR8-Te4#k?C;o]NQd^[W1*%W"VH)V^@qplV,),3*Kazu<bmCoeXTV/8H:V/i<KaNJ<,I43csdS"pMh:;b3M]^#XZ[?@w_0#Jxihvkd)wS#b+M.r`cB2ReUL;X$eiyR1.i4ED"!{0}>k4f<e-veF@-
/4|O::<*Qed;lB,Duur_8%Y@`yKR}8,C{Xzd]"xQuS?-)2l%,0sZsp<h@]rW4/kM7/
=zc+Q;;F89V+oW$ts)5h;/jm*^J/6mg9xdETu~;Spu.0Z*8N[fcf(ghgL&2LX:E;2L7g5JeG/~c~VIhI6<So]N
lMc)oPlm-UQI2p&?IG7<b0)["?I.r>2EvP*o?Toh.s4mOd^-FrG;QcRLMCv9yx>sWtigq?&BenuiHX2X+*;q`hX`69%v4.gid8dkz!d7*`Jg@1gD|dM7QwM4-Ft+8D0-YLO5OZc#,.J7[X3H/.dlq;q
~PGAy%dsg$`UI?g@2<!4}ff`cdN.|E)2OyxN"9w+"SZ_o&vnU<CT,WVj]D]VO)hxH`S27#0+yjRb6`T
{ebqnw9x)bD#?CYAUQ%_D9ck@T_!c.4p_XVJO5Z:w186J+3GMk8@mFH]NGZbuQ_Kc`hV_L3]3-Z;T&Sp[]9ly^tSD,Ibs[|^T>;vCN_aD8Hidq4=0GQt2;t]#BPrPy_)!+O#
M@Wdp#g0e!YTJW$bkvH&cK.:M"pLT_-=`Y55kf^b!"]W?^OW5.KHX12nWP9.R4.,i++KHH@VJI/Qka[ze$BrH#JTsi6`V"vdtlRconA=(O#bA+nmyLcu""';case"ar":return'+c05haTp=)Qw0VQ"Z8%N63>3PsD)b1@PXLh,b;A(cv^2_2~6&u%8vU@cYX#c~/KXY7<[;TO:z9zj1VHL/K+[b6,kCt54.GwZ+kFTaZf8zl0)8lrk~qT#6]1HB,:@K-`F4OrELdv:Z`4IDiU]K6?7nWKE4]F8?av%#J]+7I(Vz=8WN1}AzQb)f)<=O0nm|j^ixyHJG#OxIP-k-W.qKtOj_E.VWyjX!H"H`,ywLP=
r4E3*)^KK[e>OGO:Q+:7kxhCz?h+N-Q&(so&islFdoI_5<9T*dia(/3b:GRp#6?StCjP2Q+LU3bWzm+!$DxY}nv$Pxia0?5H8^KbW*DFG-&ybiN^o0m#UBCuU-([7Yy//hF%pyN8)Y&b,ERlv2B9B"S[[6qRTn>[GT[M8t%bWT;nQLAY1_BD#sa5M7MD5t,2bUtC]Q`_,(`Z!X^-O>h?mpz_YC>MblJjcmh/C@dUye+j7gv#vlFkqU7BN"qK(RrI)cymNCbcuo1lF:K<Dy(=ieTkb^)v)1fVQ:xvyx:z%fyeYGhluk9pviEG#,w
IL!@vkb
($/loZqyfx.i%_:,hX;0_]ly"6S7V@zv?!1CMIX%w_2Oh3?cf?E;sCqF}v57OG]ZaY|*vaWp7D*+QK5y0$$r2h[Qzfv=?eZEG:g@apLJwC]-~h-:Sb%SIL{@hA.wSy_kUI@^E[97"Glb;-wU(%L)9[M<}ctq2vZIJ1YBjb_#;8]dl=|w=y{4yBxcXyY(Rqa2yA$:*5h#]"kV%&1luqaP1wCj(6Va#jhWy?!mwCiT$d~8.A{%<[Z+e9%>CNp]e"YSzx"jH1qVs5OG-0%Ax^|6EhXT:s7S6P[5JHh[U#&=y`76hBa[IqfN/311O
.EwAw4uNzNq)70BKY>Vo}AOb`_qU$jrw*)5;Du^^%:CkhblHwtiC"p=vu""!v6qs`.S??[~"V0%xF>J66[^R
k[";yq*~>{eN1Qk"v~t&.s#sZ{#JxCM;,4_F`&UAS%;1=&dR8Jc5?F:QutG_[T%7MJ+{%eDtRAVm]I7:mJZ.rf1u-4:apgj:"[mFI].(S8p&P"_CY5OyY&k<>Qi}"D3t<&_pOZ*lUr/fJYP1*JFO%Al

0pg;1kN-<i60+DCr!oqclxG<)K0KQUh=6OIZM1ki~,u-vsB-T<Y<)*HG=@eFB7<1WEJIMnz8#czcO%3TdW</15AVudWl4"@g7h*)A>Y<,[1(oKBHQt(^-%8o3+8G}y&wQHD;wu{D:#&YuY3,hNX&o=4:V$3qdz%;JEw$BZ6Qu[Lqh+X&rDw8wY]qOSPtK.4Dd/,Y;UUhY^#"0(;e2G^
GKmuCNHtD-Ob{X$i;Q]>lY-EgL@2rG<I?F:M!
2DXa<3/=*Go8v</[r?9X{yw7,I7@@HZ7IUAp:P[*!n4t"]},EA#K<)NR0R"_!.]a7HcHMBG-
_C-<@6n|JZb$E>^nwQ>bJxY]F7,E1SVKJJUg2C5qd9d88|5C)xHH#th#[
/";EAKC)cO#S7dA;w-:A42i97_TrsZD@uk3mPMN`Ta=R;Lak8f!ReL-Is*sg#M^s-uT9hH?qwSbL(EDy5uak6e*6JcU43)$RN;wzoVwIxfv.fWQ
3Z3$oZ%h8<;jL=>%_4^Npw1C]LT47<z!nKhJ;p^?OZ>/xZ5uy
_pRl(3Y!<C((%RXKqGVNh{+ywtE"Y;
~fdq_KtVWg.?^@L#ZWBkD3p_{bWN@@xWvWrCGupE#6-ElDs2W!KR)R`DcVS%*vUi1la:LSk<d"sr)R4On(@Cx+
Ic6LJV
AUXKoHcvY-4Z7umNC?Gp@nYQQdIXa?%5RG)&sXxdcE7X-&?50+l?m63QcR[RO)fyzJ_2{*M8VR`;qm"/-PZ*R3d)ryl89[x,VXKAC:^i#u/9$mVl-vc.t@U1Xj(Y:Zc>-P;%i9t00p#Ur/IVXRX]lpr_L)+xsyl:J+D#RX.7M:4E^XYAxC13)g~q98:AdPU]&)
/sJ=`?-WBFs*(oQg?n]XQE3$91"h?WP[.".YVT`WQi[d4*9&=#d}qsU=<,I7h#Gj5j3kW6FWS1[G7:<LNHy(/eI-%[77HZ8;bYaC@<3@K2Wn=8N#UfTgG&E"+}
|1;[3%5v*7*F0,5t|V(J7(!]0yKgwGnsSpYigl?,AF#D=_?R
D#e0t}*
M/[ofYa1@Uuij3fEwp1;RCY?Wq
ygL`}:"9BGv-Q5Ne5PkcbP7AZWUn<DR,*-.y/_X&3!fai$<xxL;k,>%%FiEolt}<I>c<V@$W;^pZ"<blI?vr4qb4}K5Nj+KIdk"
LUA]=x<e<K3GCGzEP?E.d
JFgL_CInhaQ1=VE@Dq7SXR(?C#4?AL/0dhIQktB>54%,0fA>qU9^vDr/;!69=pEBKW;;-BtRY[&iMVFS~#ujQ@=Qv-Mem7AZ(-y$AR
K"Po=OWtX>c^d~)=3HL_J~K4M
*@Xw^Ejpa,WE%jAUnTmLK3hrh>FID**n`]E5+#EJF!(U+&ymJJi0I?^&^Nv*jsQjH/AYTe^-kA$x=a
n=p"c[D_`;|@{?-_9l([fWE:Xrea_u@k#i0Y61n5&8`X9HL8SE6k6$:ny>i4e@t0_:ew"h3;&rp*YTgFqnkT/]:N_:s*FysPx1t!92;P*K1j8Ws&KE``pN/ua^CnE)cUCcB<?wQs=WVfZQ!/UDyLXWoybmA_hmOm5p~hvidV94-&(OPx0k;ou^|4"gLL[?bb6RS6WCSY3]W!p^"AP^2QmbkJ*a@@2Bw]6DINSE&je;~Ow@eVMi2M~w]
COL7hB>sHZws"7jL3&wC7O5E}KEv);~habD*b3_0wl7Cc6;h+8b(G>@ahbAqE2oFKn&AMj"w(c#)FBe0bK
Z;m`0c=)1T-oyqr`x;>x>2c.,cSm=%H>/0RE]2
cKq
Q?#L2L/f?gg
8t]JQ?^6*
N)Dv<-l4_DqyZ;ib:ehAKae_4^$7vJ-UtH2SbE.$VxAu*LdRdsz=~qXqgUcyO)6uuF4f%+wPxK(iWplK7A25g.OKc673oU
=NIBY3W/3pkV<*U/8P(@-q230`VgkKZ)>Q6v5(kww*:]rzGxyzHT';case"fa":return')s`09bSZ+&it"8g/XTdNuSb1?AR"%7i`Z97%qC?(,`"Te[~DDS)i=EI1,@zk?Ny2xi#=S_,)`2M>a_vA6kTeFA@s"N"Zy=R%Zt;L
tWva`[f_:gvML}E(uu2%>ORSlO<kCaM2f>RWEh!Noa@;X*(:^F.=JHe?,JffW>NK^A&6+k$AyQXI$&)$1Up:*wUws04p?/;XyvL|z#Uz9{oa1DG74LZGy[g.P9A1?,Q(!o^_Til3anglc}EgHv9F?RhUlN6tpk!8_
o`N^X|uZdbX
qn,%a#sz=lyjl
k_Y_M%KHwomUQm!NBe+6<y#y9}Z]q3>w`Kp2APdY5=a.u7BH=sHOXT0<gV8;!YYvZ{!:m_BSll+em9D2app;Ky,Ff%kk/4#[I%./?5jj,
Pvv!dqQcEi^OImHD/N!^A1$qUHpq@pYq).gM!&%G8M
/3{X"3Z&]sy0^cf%)kk<BU0Z:T1r7XE62*iJ;dl[i6cLOp7KM,ud.9Jm;7xG&&lX/=X5L9V]hW{6ap%q@"3T7CY#P>NG-U--G>^Jg=fz$:7PqGGB0TH3~o!Jj`H7nA/2ge=m%^Zx6NBv4NwU<f~jg#UwJyuVMk>A}^~,_@Kkv8]Oyh]HRrRF2J-ZsyBjNraj8oL7)>Qm(U=VgE*RmTk[|
w=ZE0u45:QxlrcGo<f[A,"(N)&U"`ZdLxlgL?/S*~0@+X-xaWoQxT]Vj&"je`DCbovmgBw5"e"iqbg"!TQ]KOY6+Ig,)x$(>:K!?9d/L;Q&cKvGYaL)$Ni>y}Z.6ZQR1?t6PL6h>K0#$4/WJl=B1*ui&;9L&x!$8Eqx5>OL2V6VB<S=]~vz6Gk8
i$O"*Lh6[YCCi:.F_;0ckLYS"0F1V@D`Sq3tdSF#g/:,bkrz"Q:Lusj]"y~_D;Mjx*<qswCy]#Tnn);r!si^j2YL(#)
YAhCE<<e)"H
>P3I(75Nnft>eSd]i$+mr1llWCV6S-Kmv"ZBLl!d%c2cyc<4-
m!br#TN"i(Aaff%Gj`NC`jG*zokdkACSMA7HTMqWW)!"lr$]Fqw;<+Em+98q{1gQY-mB?
B!n),n*aUCpc"(5c|r=Ag$I8<!usxwE"Z>^2f5/@k^NI`7-Q:/sD(blv>lD-FYK!uB$7Y;E96&DW&x*m>]RBIa|uM-de7lABNWycvL`1qO}(C_;Zi80&XUc2GocV#<%LT8/Z0@@$cQ_C}a#S^&zA<x/oLtkou0sk|N9q%I6D7YYaVCV
Y]mM~pJ,y4jRCQH++?`m-x9:{w8Dz1AL&;IW[E7:!F864P1)!QdP&eN5gq|4]jfg?cEGWYZ8hn](PGg637=wL$}5`K.#:"`([K<
_-[evGaGTL5]/%|IhO%9-acXCNpr(T(`9:/:KPJFl)WOb]O;pdN^`0_/?7S#2Xyg]$A2sg@R^IX3y>;o{S#i
?!u%)"OX0Z)acmZ*Pmf![,$EYL(Tt?g+./,ntxg+ADOT!|5`"7pUK_4WgV_OYllTT:y;aBx=g-ii9bFB.f?!6fe1:F=`.Nv7F)E5tu(B0c#n[%cV6xT4UaW3^&YoT[0Yf<=mOIOE&8n(YtmXestsq&O>SiE!;f[!*(`KqLfeY<Zl?eGLg/QEbgu2yZn7&`ZVLToT[v!FY!rh%prWl,GUoqG#ufBnJ-aZ9C*@)/*`o(0*])qrr#1l(mNlg;Rw2rZ*vP#Padwg8p&$L9nK$=/XTfkAQgPDXiWv#%SLFUHRmId6?vn?KT,$Y(--Y<tVYoIhFP8kYUWMRgKfLPTDE!9:i@$Dr;uNa#<F4r`4uC5PZkxZ3SNbcx/S_m;@Ff!4Jdh5Z{ny`^.*/Cg5vb#taZSG[rf4n#h1_
QqbmH=!cD/+ZuO^_d.3yV-A
ZH_S=mL{BjYyHK3g!L7T2fep)1a}<+&fv`<n)(G0OlL9*b(AC:K=DdfHX6#zk|stIhE;)|?nD|I]90F)O*m5w^U]E<[I&k>MV"#tn2pu?$35=irjN@/y*/
}H&PLhkUwb--p(WE@ap#-A(q3$Xt.CPuOEy-ETM<mU3#No`,M2_U]@_qMx1=RR/IyIaja(!cxu(8=vZ[3<R;n3"Ex)-`DFMk}Ok?Ok@=XNV+RoR@_AXhRU6r[X
_6xt?{SrQnl8uqr)%u&V;U.qA+I^vTRBiXZ$t}_L,TALQAWH0#@HUwLf/iH^^tQjFs
L
g0uk>["k+AP:^ukc1yLQR7[/KbKYVhhYIkpIm^H/1EbE#@`[$FPO%go)[CVm}R5.DI$3(KjJR]@1W]7)!>T*R/Ln|*;#12y-4xU_]$70Cp]Z%Cz-hmf7eqIO8ImUw!UQ/w21Oj%H@to52ierNW=I-JMK?3Ar?iQ/
8k0y#qr20wkV4MD{Gq!HZouAbQL`';case"hi":return'*c0KrbOZK.C!$tf,dqHM<ebwt28&jd=SWA@l2*Us:+FY)
n]9T95Q@>"9/18P*.1>_VXn
mB;ZU(PVu2dQ{S2kWbAl=
zCyL5_.S~k7o#lTY|9,AA>ocC
a>~]ba^AwKXxB%vyk?G0`?KW4uT)LH==quA_dn[I#^
i4+Zw8D4w7I:Bw9Q#>`Y/@J?Mz?S)U0s+43N?]6mn];fQ06,H)=7#b!JR<v8$RvHp".qwlQlvqX3;&_(",qZG*N@kHBN3Mp;G{,u[r^?G9j)JDi%LN^BE]4{4th;tw`P5
&9bF<a`n(|UrEER+T~PXGAk.>RM0jy^G;1ktWvs~,(PJfq0r@ZP?).#YaFW!@qV8I`:xw5UWO4RZW,;)_AZ5obyZw!,pc79a7}q$Qmii>M_Ek|-%Zd-oUX]aGMgm!XTFAwj
r/iLh~Mnik:%?ER~r,uMGnE7`:wT-f"j8iFMQ)f"LW.acBw,<sQXi=i9uWX$,X"`e#Z!Kt*;8QWB3GAy6pNrr^5}yZ[q6.9,mpivo:s>_}JV"Cork/-2P.uOg?]MRw6eNXkBxNPcw
s;Cj+)n9+&hJ,2+?7J6x027I^
WJ8],^#rv_fM`&Ry`-87j+vK8N:3UTctk>gPl2&g>vu)7(.uQ&,ifmYL7:SZbIU7tlnDt|.|%x"$K=eBvV=Fj)Kq)s,lP@RQd9m^20k*MdL!:*i]vZaY6H5T^DPK&!nZJswB8ZhEbGg:o1YMxRf/m[`T+G%N;kTko?WRW5EMK4bfpdD7o^PV7+:e;x`r/%4&h=g+uDJ$uan(X"O@%0%t=-Q,(OL^q5X
3vptJS/L]2OUO8"r,HMh<5ITop_gZ6IJBFZs&x60(;Copr%(`j>k6+`"iTc2-LU97?uL6&iBhk7:S"W#XId;Qe_:M]I)?t@En
dqvcp*=kZ(!W:G9}75jhGI^qaM.(u%c|Z-e;X!COx"K=Nu7YiTa"wHcB&SQvF.EzZ}S-,o!%MlN/1-/)1C"W7,l+I@#Q+v<kp_6FV
vWH,f"DdStZ[y[p+d0o!9[Rke],`fJHhRJLz.%eDCV@Ts&O.H41@d!NZYj+ME14iA7ESf4Ht3fa~aC/9Zpmn9d9ALf+e)qIXCmeI:q)/:itGcqHE03.?Tg2W/.BAvaT?O`,(6:ZGK+AimSt]I=#u+i`&ewmOGl]cjp
8<T[W6r_*>b^B`-Zgp`N5CQ%Q0rc@>7IJ*|T1ChoP!=rhz(Q)QaM2:$=|42d&7ef]>XDr6jj1^G9OW7*CKe6IHgGnVo?&3(K:/p.G"=uF-LXNDq.,SvutyGCSFs["73m5,dr"-^/Yq<*)%2Xc<1Oa6DiWCc=XWN-BW)<utGtoGnd+1=sbRUk~-s1NbkJh#bFrmsrysEQeq5A3PcL8/&0E,sY19N=(S4,3(c+0(!Xk;@KDDyI`w|6v2{Z@"0"DWNIns"JS7R,Rnw[A
THZYt.cSIa?dO+WuMn"2QU+[x]?6.UZ@Gk2
UXN8@BR-Ts64Z6!;7V-wCp.4]wY3V
"7wbkDW/M-rP2qj#O,(p/nPB]gexK)~wNPb4pPUy}:8HCZXrfas,!K60n>r6
/]-BZ|;cdGo?<qLhoNm+kJ*et~l//[l(h<ykI,;X<n@N]@gnV`%B)-[jS?tVi0Fmo#c$yfY5Caq+x2_wDf1FLl;N#T5[RwAIAfY+LtHe-TM*lsJR;4pfM5`k=/,
p,d>o
i*50,Qa5a~A%u!>_?nRUi_7rxvm?Q.1wkiCgIyOVa0?`6:Fmt"MOsc9rwQ`&QoiX-L+mQ<O0+/Ly^,+eSE%2/P:{4%A:"tcN(I:U:Sr$I!QDPdlsJkItyb8a?Upte9y0iu,h_?paY!3SZp+`:*EWs@Sx!G3foRmECGRCG=mwf30IwA`+SQD0RFQK^"Q>oQ8KCrHNT|CYkJ,*On6""oF"r*B+YiF{.ntAY*bR-Gg{$t3EA7/nuh?CxgqK-X^m`X(FJ;v~9[@m>UQ40*h/eC1+BG0ww!d{jBZ+>7NMJ}l80!O}_FXP[h9@tD!id,p~Y]$cqX",B6PGS&OoBFmzN&&W(<4_Y{0l/)2n*#A"%cQXA+KY+JKfj#Z@Bl:koQlL-TEkgXaZhaq~1eM;k(6_&Cmoyy?Co0O#WAs^3{odT.Mz[O_U_O1lLbo>
K1A)r80[e8MF9C&&U)NDwT0:["JQssXBbc-$#%$!vnF.GQYoec8dNSBoWY(&O>WW(&QYOGO2ru-*JU-f.g8Nw"qupC6k3"r_JQ3hdik07@48)8DbEn%f)q<Vm1[[lu"@!e3yg9Fjz6@i$i1"NigUIm#iKNX!^c)xSAjTmjR3(OV0Yp"5;J%.rA+2}YHbC6GlQ`p1<[,US[$%Q*Six1$d)u{&cVTPqu-ReT|%/F8mhvz:}+?*?D`K
-
1LWk%5,X9Bt^6vTIWl=T^iHauSRd6Cc2HVIhpLrK(]$.3QjM1EEG>+="&5XvI=A+C?%BT,bv
$O?YlGKFt,I2e*n4(D="F(ZkCN(6I8ZQ7aZK%>-jGZ]i1d,u7eP6<
kPB;uC8iqU_Q,wSSUkD,U
tfXe$&|y
wi.MKUP;"ndDL[(R,}Z[Ojs
B9hwLx1N(qEbd|tZ#1vy<GN+FQXZ&KB$&FV+Y2BKv{>hVTlO=wRX*Rof7l7X(=cFFfL<GAii4cm5iJ4yn9wS&yx?,LDPy)L6002wBv7+4WX_,mw<vl:;.i;|5BPzuA2N?LG3c~U),CW<!J+o@q6TV[c[fj,B4%1EezOy#JyeMWT8H.dpT
!bU[kp+H`[.R?2y.-*.7e&=|sR8x/")?h.n_X9ddYvR$F;+0%qY@0WhzUM)Qi;`8_4*obo>EI7jWADwcnlT{Uir84.<ySbQM:.=Ip5.X5U5&ttVt3T5npk.HZry:t~fcrX=,,j`XP@n%9UJ0=GmVhikTw%=_:5];t,#x0RIfA6"4L/yYil
#>TSE
MyRMGt6pB1tT4Ju/=*yv<:=`?!@*e4oZuFY@h&}:/$j,+TZc#V"=+sf`s.X_+,aX`mtqE+:*DYVbB
Q,5/$*J4?S}Q>6#oWfN@Tn<<fP*=BMR4s+&x^E@S&T!7d^k$/!K*V-TkWYWV/gm:,N!vOGD2#9rW/trl-:I>:/9RU`c0X%S#9B0sO>5^*K{?W3iAu:A23+C4Zjgcr*~q?]=&d,-QtSi,8SM`,
Bb,bAggRhS?gQZ*Ch4+bhq%QeQ?Z6IW1J;Kv;]G%D9OLjWF)!;vk{V/p-f1lU^U&gM:SBa&G6m/<-vml]Zeg1K$2No+A5w6&Y$omv79$k,W5v03]"RWg:X}8u-u".^L9ukLY>;h;>9=*5pvI?Nx:gnO7kV<mxj1W8m3>~T_jrBNrU]6Irqwq]:)o+9^8.x_yBIh<QK!"^P{dev^?JS*1(MS1-T_hz#kTdlJco.hLBsGZNIAZAV;vI3?K}8qsfI[Mk.8t
y{Lgp:TOJMvVa_IeeeR6I&QzafXc.3#B%`v]:u[By
Uh?6MFwqImjOE)$7r8,r<}e{dPJNc}5;';case"bn":return')s`@qbSWB#A^)qyA`)p$a&]i`L$BG*vRjNX6v8`FE[sk@GZ0AHvVJ,WNG=@@6(~?g,poyU@`4s/;:QoI~eG/HMi@HTfW=J9-RvfM~G#99GoGoELw]hovq.Kxs.0jv_R3$WMA*T"
LgEK^kWa%U?yiiX`0clx)T6_oZY`t$0O$e6Ryh(l<(mtQ-CxD[l!:lv2|#p_+(Hx{:IxqMN7|K4
:?0L_h0_i*TW=[t6|A?C7ZH`7LJX/OB(iC1vO@jJr:T3D3nw{u4_WB4R%AaQ?$6UR#F.3
v.-^lC0w`e0k3knNmHEd;s[I|A2umo>DrZ3,]&w3p4(q3),){+1r#gh5B]TU1`(if%a0R0BOo0;9QIbL_5+[4M,0=V$L-oWS@f(]NDU>OS4(.hUXpCUd;5FQepi3:"Mqq"XM<,xeRuv)n_G^}_2:ITLbX7Y9LF8D5vC"mn`&!Xf"iVi&5&EJMJ23/Z4J2O$I`vj]BLcPPRe8@P6VVu7m#<cDf!-&7!B-SK-sA=1(ar;m+7CZG#|c%8sIvPRb?QDWw>9Kihw5,aq/D2N1VVD:(t?"]Sa2b1flQt]X]GiV;rh_qgtMj4x96M3&]"9:Kk$lbs[;A2/79"FNYo?l9#.xnh`o@CuT.YFr>+oAkvT<W[v^>D<2R5&=ZR;-;8qCYTw1|8V&6$p5k$jtIQ"eX^uHX^7DMMLxyP-&/^ebB<X>d=d/MGE,(/$*@bl:C%L.|do`zub@~]Ewm7_Jit$1o*;w>UpF
lk;N9.VaYu?|VIY!D+EP>Y`L3+qG#:S$Ul:AUC(GB8K/m[b4Y4@NvfUhlW?4/eU
^B/eI*k-oO1<`KV@wH2<K2ezqp5P?-hNUV7@2P-Aj=,;?q-$k46JMD_19k]y`ZsevHp<%HYB/(:`GG"6Lmo@l|t}Cb$#pbe8:b.bHZWQ1;&qjri^nvP5$I`GOY;7:EHh*iN?OGP1#d]v(5Iv!Ce%:[JgeI^5"].:EQb9eMD>o}(2ai$F_OHmKY^po"j#[_P>NMw2OWHtjaO2&CVTP;xUAzm#$/x(H2ul
HO/Ke0i:bqOoLPrYM+|9+<`lQf?G9icy5p(H[2ea-.~J)i^^OSCyx#,%
ZVP8"[/04og!P"?l^q!:l+tSwA<eABk>$F8>JaB+t(T
p:&LlV9%<qun):kzOniN[HS2-vU?sG"?dpbv1Hw&KnC5PGsMRaXI)=9Tbj0ZD6#|E}7e^lyIX5OzqxHxR`K!Sr;ctL!7UOE,fIF.6]Xzm)yo_]6y:^<4(3RG70LP>CZ
YS7ahv%3RmI|&zxl)R]x4dH1@7CggM/Q1~C6E2kz:J:Hn.::^#7H<ueVreuw`yoft5Y]vs>7"pF3-F8)]wJ(IQ$:"S
m,Z)4uAX%[|o3fv9b5?qu.-ZLLU??4zOYv+:l
n_)+]&q#!TO$%ffgo3
l&_o.2de,[U(=QmZ1lZ;CdL%="#"y+dfwM-7Vfr.Jyv
+LZE0hNUbyykE:uLd/&{fc^f,URyL{Nfex6?;-F/YOdkFgsks8].%F&!K^<qQ}Ol+^fe*w$oL+eB5f%#kftI$st<uH
yP"v!DOS|#]nM-a,UhCu!EZTM@agr#Zt(I0J"K
^3Td!6p,V&woP)(tMhruxrQ6ogm<U`A[rg)Mp-x}2^(QEhW09?nQ#9h"L-F##XV`5JT
rI>Q8I;q.SDYxwesKreWi/`Y
9]h6>^lEkkn
Xri(59y^lXN3Y=BL)"`$~K-PyX"kpj^%>Bh*RTG$jAX>[jeHX=)#,k()kaBuoF3U;)%C:06#`gM"WE:%Fd~2r>[aOxa#hi
wROik~JPcy1)S
NSDcK"0D<Jm3C>!^Sb>agUTV?>WyppNm:tE.
N^gF"Z/un$y"FD{d^wD@r_qfV?(f~9^I2k5o9>Exzgp5`j-1
>1,ao:j>T6yN<o%%6;vMCL]aD5H@2rB,0R8pg;$|vc1%gmpOFic<761%R7xi)bU5MX<zXgX3b0/GZFnbQ&_5XKh3Pq^Pn*KTU9HTB;KkH%8uv91+;yKe`dwU=7PG7w5cqu7mnq>5?ElL_G]{8sI%:)A8XU<9kKGl#K3-nKKjjle-LtGZ,Cr~GxeeM/_0hTcx<}Ve((EtVL0"lGXGo[2rJm19vGD#!{4}dr7l/+^ImY2rvesa$$/X![ifWeQObrlcZ]FShBlQ5_c`JfTgDY2Fpp$-MvV.T4*OBHlb(.Tm%cgaoxw%]iSzdXR`c7@+VN00d{UBLt70JCi)oa%k#`xU"4TrO+Qn[/oc5hj#M[lk)~^irOln-cgivUB8&!DEa9Y!YBt|m-bIO!Ac`Ni]l&lMDfZqGjx~aUfv`rnNVG*BT^.d%k
h?tm*Xau/fV%Chd?w`](q
uo*EE9~t8Ds,1EQcj`J@))&4>)JZR(Y
].O=]s|jcbP7RK5,rr,v~^&XolwUgDiI1_)vYTmi&-eC/9Rh9oWI2;DGM/>/`S*,l@GL>-/*-gVC<+R;#ZLe-spTs5E.8`BT|;s[GH/!uDI;
TWEhJv91`/nC8ryAO
jK4W%n<5qT5+Q3[S(&a
M.*qhsJl]=Plp1sWm{08q[shMo?A!|+<BpCM*>a38TQ#rc;9HU2suh"Knh!4>|NU`o>c+b4(?43Hm)H4LJx-%^12y!<+D^>RJz>z6%[gaGX8u;AtmKE}xvdc,f
SfdWC,%`$LFNnQ&Z)Fu8
C~y.[3e:g@,`YpT1(OyYU;jme.llP)p&4X2fM/IcLt4`A4:GHNfx@;1jRO:}w954(goIn*hk5srfunIZdrf+M%u5sn>m*v_3dZZOX*FkTNKKq9Hc[GDu&&hkMPa[U~0`JL>?VAt,VkdyFXQUZ(NN>UX{L?>E2PrOjxr
^JgX2zx86cM)1}P5U#5eBP#SSF?1tEu7TM&B7Vm/[%#J[%[K=^Qp(yoRnqPhMb:
qz(?!3Eh6PD]XUN=@[8yRgkZe|ZEV0cNhsAk<,U&9W,>&r&QJm%J%)j3pS@sIF,8tsu?9JHcxtE:DCrf?Q,M64K`k_.NB=IwpK5wpiW|.zlfbnK^]wWG3Vn}yWHrAnFLWL&ZI$:):BvGIL;DS`*mx3]1XLL%IJo$
l]+#ywc:rGar$Ur
)
#`8*3tkk@**&VQkx)^%G)#tLQou<{D
nA<+$B-z#j7wEFt,S1nU&W!<aLp(&~&~rkINR`o1U&M/grU@1*N+#e1,DYJT2YG,0|JI@Nwq2P]$gG_23l+Z(oxH8wk~nV_`d/FCybQGqp+
WesAq*k7x]IPU&pTK6Jc;xkrE(I_BnQ^bdvZ-0rer^#Z`]kr5%Og
W1q?bYLR`hgGY9Odafo:WY&S9].I9b>+%b!W;PWq&it]Y@wi@aSllK2n{$A1PBr1/';case"ta":return'"sXK*bT.0iCy8<P%/-1,iibT?lTl<N5h6xD7=)RkUcK$v*>B]-hn7R(YL
oL20bB1%*3>Z.!iI^P2>E@y+_?*D|>G+peG(a>etWw<o{a2cvLZvzL]xE+;t7B5/cv~!PB@F~h2oh&op%v[Z4t61nJt)tmZn|2=2/(iw/(+N}tw[bHabg3PRoKO/ok~R2aKN("d
-]`n*GKw;v^glHxrb5~OuslI%xbk"$+jT#|7Dm>KA#&wOukG+H1cH]n&^B.i`$dH>BKnjp,xu1g99b3T][QQ:c`aNcFnJ"&mIrH*1BZrcj^!ZB}d#[ZjE8!jr6}[LVBWM+EpCtQ""5W5Yy+th%)];>pn
hFt3sp#yO6*
$.u~eV&74Bwsk-"}=~#$eRMet*KnwaW77I:Aa~w0ODS%>.>m
/$F#=e=^|uCBWWj)IHwrAZbwjPK,0*D?g6$F/33T}9]U
(M"YIfloIF&iZ)I3_%e|;qWtXZ5+qHwB/fj]^}u*@frk!bO=JvNLUGQVC*Ce?xdSwY1X:"0I"[l,Z|7S*mcm`Ee#w(dVjUZzW#3:1:J?[QO13FXM?XkNy3dT91n(gfQvYT=b86Is.;FDF!+HK[`sv_4-LFn}Y(,X0bPutK"h42f1@j5d_?hH/`c#
d5"B7)0O,3pIBl[Qv34P))&`<>+>TRA*U0G++d};KUqPZ]6TnCBnheCuKjd-}Q-Jr>_lxZ#:I(pxh(n2OC|><!vUdpodEXnYuqX*}!-Rp=5pxj+R$+|g~=y6JYI0JZwZZo?/nxXs{m^98ST97
6vf!]%pcf!-(HE]2QgJd;$T%vPv,Xb?ms8_S`_a"UiF)$=:d5%?vUI3h%+J5,_oByYT,Lt+FhmAQ0uL?j!jHIe&Ee2/Su-d*E>~WDLnsa8O6W"_`=pP+:%bvhG*!)W!C(6qw[8FP[g^a!eC4L=&.``cqSAF$JXrikqV[r!vSi.XYPtN?kLH#QV,rqNS*
_=.^"x6xo^hNCfh>iq31Q-G5ep7z_~agI05xb0,yG5]]22k!r)2y3S%h!qd.3@#I&*?5.y-Lt%W;c=0Vf_LzDV=~+m[BdpK{M=-^)=N}!,.2mbP&$28Jj29glr:4WQ=)rqqK>T+I2y&7
}rqqrA*$foyC8UKB3XoDVQ~QF.=U4q)4MKrFml?Jw]z`I+}M/3
wQ@CjQ4b-
3<S0xIv]D++Txuh35>(E85P)h;nvJ<vX/RSd_aOKoTK)&USx-d1L6CVTH#mn
kqg+=d<+t.}:4r9i?Q)4{(*X;
LHg.)MoNAd5=BHzi-J*hl<H
lX`CeP8mBnb;j@4:i?w4I!yK%@p,`X1IOTH/X({S$[3Ne3TO}n%6h:3rv_Y(@.BkZP<P1:M-FXM>O=_>oIvGv>L11^aX+d3)Z7Sq;J!oSZ31[D
k|YC;)nq7Sf06bTi18?+Z0-w32%ne"Yt3{:pqdqa=hjC#<:@V*UL/K?hb5oj5dYpDKTYIt]jmq2MT1Ve:tXfYc
:7-b>+5/N((6PO/;)XJLm@nR_/vg)/4qf0xOk,52tcnTLA-oJ$y6}/BQ;>+P|&J1F1}(.6]D.]>q/F?,b!
HBO|MXZm6qDQA&f|Qnb^t*le]MZ90Rg&=FjE
05T;?GEe.uor6;5PZ*WRvwD1+OL`F(5ym8ZcrA,wAa`q#?2];,y2;6pkk9um*
K$qvYow;%<G4iY4tut/Yka!>^)%j+/|M/E1D$ojBNs#$><Ug-.1w?[F;^=5IG0C(#d3EiZM]fDo[E>]N#?J@c&^Nz
CU@yK(zR;R:,yg<8m>c2[SeH.9
ceLW0#EYPF2LG;lO]w]^d;2:mkjLNJXRZk*$rbT^gy2LE$-z@,]YYAQ(9,F$/ftSAsO$TH:["+8MTc/Qe2n_A^1+aN#l[h6#i~1hS~llcX,c
?(NIm6wo}oQ-qhUwf51mw3%SLB84}NgDL?Vu^UP+xI~T|V)R?d9NPqu5dT=jSByVfl5hie!4Y,Efj%=t$es]^3l)I,b0nRR]Vy^+`GqZ>O|LEpx0V,"Q|SD:xuoalj)T`0O$>a{;g@^N,!)k)5HEf,bhCh5=A)"aMg<r06D[]G,O#_>lSgBo-b=w?Fr9h3*(XV{dk#?V
:
f?TAose+nUp(?V<#w7<
O(x@%s4p5~H`AJLzZbI0pxgZu5?7hP;g?vV8Li!>qj]^IqE;Ln(Zf::hwVE%I4LFfX%;93f1">Jlk6[WbObFiB5bGerM#SjL#,"Sh
vC:0MGv???J]3dYJ+;JTOO2rXWlYX|0xTwWN&DZh0{.,k&?0#uJ>c{jqx(rGVA>$$9C^8hkbyelW1:W9L1Dj3"`]iLhvN8EHw~`ekt^3frSO!yjRk$!^qn6U3=
^
?4GB*v@C.H:pmxay2Rdt*$_ev53I
$8P?Fp7M*d[-i,!jp~<Fo}e#NpQ</Rr4TfYY2@K-5"NA]gUju#bcZ0ZGSP^6:[%*q?&&WuqAZ|>NcbUNX4DTt1S9oz+R#:jL!mgpXVmeB7g+J!7D!-KIX6UHccJ0G>B[C~+v?#qm<pY8,[;s:uUbZX[]5Y9u
a`3%kTcl[Pk>Ye&W85`Sq0,@nD}q6sMN:wme947WEq@(bjr/"Q>@&<,Qrl:/-si/_-(7CJ@,^.:pgI3SyWR@:kqZG7+ahm63Wf}.rHVAY79:w>.#i4D>HG1cM^/JW,JNwp~U%Lv@}y/Qm`O@fy$k=aYxM2:*6hc10yp&TSe/E7W
Ftcq{:;fgV?%`[{>O`""R)FcDT[laX6;Pub$hh%[ZN:Hh"d,IWu[G*a2bUblwc1B+39mmcZ)?B*r
WjW1Ed[[4i9pH
=,CZG01=_8';case"th":return'"s`;zaP.7=Nn[LaiJT*7KGk_;M5"@(z#TSy8Yo,,7-(=t86(&4dT#K!09/Tn5M2Ia^Y
&/b8]^3?/yFr>]pkrFCL:Q-xOBxcoQye*rN?6?F@*?K7.FeP_Z;]=`[WGwxBsZ4gnC@EyZ}?|?JX1/;
iSS5:rkoWd
85,JUj%++W%AHCm0[tv//dLPIGfDLzM0/>)#sfdT!MI`)pi@oV_6kjD{nilpnG^/hT+p:@b#O]=@"a=w-wx+$9^<fQB?X@Jt$%#u(iPQKM.n.$Sp"}+DVsiPuj.L%_NiE#.NJkUK88]JZN=D]~+0+[F$rVnqCLNBj5_3Qc(~5I_iC5/Ht>ZP7|@X5+?.2/)]eC#|Hxn4f1+uJrcnr*7O2>=<$6"tbo)8`[K-!FB"hw>9Ze1(*+Ni+Wk]x!yKuERs`[.37J]-f-#!]m$,JimCs5<P+(df2lZ.ZdOkpqL8`
E,SG`;^^ot.{UKqog&qxhxX@Cu./16:vn9qd]9e+m`*I6f8y+ws]0-1`]U/-1VZ@ru6[5Qw,FjK~+;#+hz6IN5P%N~GVmb-6/zG*.1ndQLJ]XZY8(-1WAkFsL^.b1m7Q.zECKj*1M8w#:E$,!5X.4o$;ORZvlqVMq/Xd0dH@v=X<tUbD4GPkQkSP4twk*0s@:l>+lpsH7eJnX:c+.$iFNP6jCd-s)mMZJs$EDJk!t7VmV>;+6sI>%)5pVDH
6ldH3<]9VtJ"->Y3CGf.AGke&(5Miak9^
nNrpU0I*oR)/31*#OaR{W{6uR8p%-~dci]pXnqqts0;M:B;6R.$J$9);]+SX<Xf~w1x@V^#S1I0Glrd17~>r47%2RtVX8^=Z^[#sCT]A^@)8(z+yxv3?m~YC08NJcO-%Y!?I]C`p"Vk[oO?lxgcJPp(.R@_1!]Lj9So+Ku1E!ji>!IVZP(_F3g8+T+U+oIICqXeu(YSmj0b,`48>n9GH"+v1<)<`5"Xl^N]Skq3~$f)8<}&/,G.#
R4<G=LdcSQw_vZ4/R]CB,eXuG"N5K0$/YxmCH>":/,7QX@S+Bb&!8x.i]8
v^rU1U2#/-H$
F8#d;!~tumOe,,Jmf0U(?=~n`CB5RA*f8rOL]7xyhkVKXBT`0:gDKbD6P[$pPpzY3cRVN(
3Z6nMKkmKR>WVt?OA1R931sXpFU?`,:IeILyYzrx3tK{B+GYPWCpIIx6R{QJ88OgD+bz?|ZL;L^FlO;)k#Yc4E9*Z9M6>vK2&E%XX~RQRD,c7W?Av5c!<95C[RL}V@e7tY1m#S;#!KnGwPfwv!6$I?_]3:WxetcCokfyJ<<>#hRc`^AyrA/jl5QdDL?.5.G$Q?AbO%W/43N5[VXL2T0&/3hZaMrgW8mO?`^<p/&~n[f:#~;@@pTpv(<bX>q}TA7I2&^*7DkEAzVRcUl?knoF-or["%vd?`jM/j&6#^yHv.kt4xl9.zGi1J]1/vYok|)y<qJp!;3%l)PQq#tcV,ZKZp_?G2VvIh<a@:g&fO=^#m?.DHra;L6j2STsLjV@(@boujxYW3_5hd^qhTD~>ZO//P@LM#^|I=[%Zpckdej:iyvz<1`/S*ppv=o2K1
QUDPcdYO5Web]Y4h-DJGKm/@qUZkj:2gvFZ!}:P$EEF7Ery%]Ikn5R,okbmWSA8H1OY8R[:BTWV!&ZMf!XRQ[HoEf7#QQbRD4ID+bH_1nm_`xohe>yPkXtJVm62?a[B?V!e$]CB_:Pbb%-^
S5qmb+$xMYnh[Y.n2r-Ta^gQ|K{6=YzG@5u_3MX])wd5eq%j}&egYWG;@A4`-
A_jKz*OeddT#.Z/WRX~.
.gCY)5F6$0ol
JIx"1X&5AUuTgD/ej,pSgPO59w|_(wM*Q"MGc!Dntov&`yGD;y!@Ja[KW>PNz
$:[%vX(&?bYEKVZ0o0VVGg^2#`sT/:RcrJc1%?U(
83,Z"Tx:^.@1B,c9C[C)^=!XZ"K{0(X73fj8DR]^;L<VAe,lQXcRh0r|L?GI[1AtWyXx!X+_)t&Q6HBhLX)Q;0]ebVBm)&!YKoE.w^xW#-v:`IDrDh"y(J_>vgK+=*Gc#2`B^n
Uc2ycG$umy08%S_bWj$YC7~WkjT0Hjbc"e
asRU-Q]Fx-u?[[
fvTu-4?+`,JW_0xTiZ^5SiUsaX<2#i*?4Bq-R@,Y,T>UyeMS$l9VGT?se7F<Ur|CwKTr7/lg[,/s|d+[h#zffo{3&UPGM^Bho3XMR
6+X^{w"&w.w!eMXLDjU$W7eT3$,rI>xeWe/IF"5O;s"$Tp|
HBThR=lk,m~A2O7vhudH#nH!%CQ>(q9GOKDv*AuU<I)ea]JO{Klh0.kh{>Q<pNu(S5z.g%^ED]A5MIt]`BTR`VZ4Yfgs+-00<V<VRKvB6hY*r)S0vOCG;)}>fbT5IqD,.r9aV';case"ka":return'-s`;;;~WAhokb0r>l]3Lp!}_B)?B!%]x$)k_TucgWANw9xWYF-:K#/"g6N&#%Oj:#6PF$
i<:WNtXxoqoKH1gcjP[qn$gp*AQMn0fBtvI1gadbM2+W^EgCa8
!nRTO.3TfQq*1ZR5RW)O^,)YQcwogdH1gr8wfFjjEg+aW}?c@z4n1m6SL_+0$[G+>m<iIR]cOa/Wqo[SUc>rsJpSj,dLE>&][Y"RUmfKo-^ACW/Z=1eJgeLWb4c}sf64!}^^YPh,;]H#:|K#XQ)Ra.7Z!@y~x3)AN+&pRxP>n,nI):L5BlMAakRHPvqEfsZ!&/NJvB7b#OT~^),N-6^UhQkt3hQQR],Q4?Go7YDRa#y18$[iQI2P^D,97"(wQiUPF"lO,I0@fKZ(K!VlHjt:gOfQ&FRkj7K
KZAusDf1X$lDY:T&v5D9v|d|Rv$+wn6ajLT:G0Y
XP+X/a]BXXluYmn;p>Gxxm({o<W?,6y%c
50Qr)/^e<sl"-45lk
#EBk-(vVgm`IYqr0o5X<j|9R(bAu5`kT&RU%#zoR#)K
U6aB=ZBcsV(K#>Z:NQ9B&-KNR!S_]7e]]ItecLb%ygl))]G3z":YPA77.H$ZjDKQD0t-E|Q`5xh
oTyyO0cH%Xu?<(pAj6J}8<ux8OB]9@gQ1b->rj(-k-G
]ZQWnp*i:!3*oBDSV3V~b0<%H6M5)%Hr$Sx
eF^t1D3Uctjrb%3wsH[|@#@CM&T$CWnQ9mSno.GgkoWfn*;:jmRRb#F^VICg1=+TJ54Z$B"%K^1$C>!sNJ(uMn%
11rR+|4-"GLT%%bA)pRRD=Z[lvo9J~
If!3ZGw
f+UKO3"^|)k4K_>
trD:Z,NmE$dEV#:8Pg7U,-vQTSv=ul2i.61OQ/$tuCvEcS%+8?s<6KsjH/YqSica]!TTQJ!*bX59sI<A"!0Cl<tN^]zvrU}H2Ua6+@jyJ=AY3$GN%^:#2tl#P<!g>;Qi<r"66`zkmlekd1&WjeWK$>|#>&0^{dg`]17DacWKgg#Y-`/L]U2
.oAu6jlZ$RfCH(O0lG7DOT42^Y^5m#Vw#G)OT9]jDRoO+Dt9?N_:Qy1*q0)tx
K_Z0*JJ:fKpy-xG12-lg)pP<2!N1NmUBgo@Hy
<``wPp?(-<.!cB7&".|c;Hsr#!FAad#7=jm%qhwZD%OZlhMqz3;d<!3)4`&NNy~p3r^__N6iNj;%7f.?!$Dgq1EB5j>uQP3
I.sG:,mq%3PLmYlg&UlQA+:e82taQ];"$@
xTY8O;4-,|;1cJW8gRC];vA#j^&}%`L{/w5k5(
U*`h4]+Dr6f.}9C"?;|ZhRv-om8nkdv4YO=Q8U3mmB<m|yjt~ELr~w,7jhDu+44Fg!(nqe"bgh,P%ulX#d0Tnjm!]Q+YZ2"2IoU(Hv-3=6Eef;7.`]En
E%.kf:P.^eo@%aKXKhH|<V`42SO&U9YBPDa6SZEP*Ey"CKUMX(2Cqj5ND|EHU5+Vf3$vdKYDrOBj>yCa_PcB4M$H8}qQxqcEa$GY%g*A-VqOOKNJ<~:d=YZqeIZd$`c!5|Swwz,`Lqixc[^wjrF$J)O3:R:MAi,52rse[>D<Q%%T[T4DXfxuQlZ<0wr97C4;
LeCJ6=%9FSEil?qV+]BG}@<BScL.iJ(T2I4dVcd@?,Lv_j[![jC%(sw3:Bldb+^Tf)[5^r)e^ee_oK]JnO7hkVC5]-4st%K
.OX_GGCa[OquJbl5gw0<DAiaT/d3mlv1/S0F5a11w=BuUa[KWYw2DjM&zHG/
3u9WA!2yRcL9
Hxyy{kGW/?U[1eW(y@A[~+Za:Hj9/G>>Rm-HQaem}/m;?,5=Q+T1u@[NZEo[>5ln1Nc4y]{]~:Z`t$S$BPL29o^
(
F05Q]Ph0D&4Sou(Zh[PxhE(/m@EQ4K3Pg;?F6"erH>&@r)`T4_wg/M%-JU6jtt{Ey`_d^*q,j87Wn+Tc1O?^z;DmNRjx/>w`gLQoZ@iF;NV#:
glo".Un%OMy^!)M+m6c#+50r`Sl+:uIQ@u$);(xTKPK:1?gU3IN,h
#3?2U$M52!b7BbLSv4L@7)Zp|ItXi#
l]2B${Av_1FhB:1tH[cEQ)wmro%4-Bm_-+ag/.W42J+{G{/2;2+J-*>!R"t5D9<d(5$[)K=9)7Wbtmkcwk?QZm[1(f?;0_^("fJ)R`
*u&!llAC~MJ
Yrnq~bcTU])txiKlKvrMZ;%>vh-51?:.s,nR0s(7QhfX,hKeRvUeY5nFdn(23OhE-Y<_O!fV)e4fz=Nk%#R.#6x;+u?:bXwPf626U-5T8Yew>B6O{KMZ#W14Ma*2Ag/J>J3sO!C7,DwPA-]eHKGF8Kpy~aZoT5t"/Kfrh,Jar#,Xx*~qb=U4TQ]dH_7=D;ud{m*pPxa"a%UD
)hd](vCpe04?JRjvi@-dc%X*W!myyqKKXJT/Osf2se<#b3:pKt-oxE<jl%u%e;8H^@u.j>$"ZZJc#TLP=fC2)Wy
<u5Xcq/*IK$k,v;M+fwPF|>5!BY1y&T1#ec-+WWkPPBs?:W~(55(oeh9$pJ}k9k9!PR^kvYr;?JK7(VdE7yaEdV6;q0k0@Gek)r>qoUsREqAr#(od/XPlNL0g)f6#@.YvJ`ID}A>3EUyG.bgaFG|$RnHmLMv`4>SHlLq[zmffe-z8
=uq]Y0mcK,[iHLspPup
][UAW^LC"Qw.=DwI>4:<yE2R1Pbw&@K*Ue*o@d<]P;hz&`oC%&QCx).[;@t)W0)uGGq:8q+@gM#keK+$]|e`@iZZMMNV3$qJ%`wxbMw{D(Nu73%PZ`mE8F]AUi]NL%,a%/@UrlA`6L3hk0uk
,qIf43bSjP-LR_SG-3i;!N|HZ[u^CecRUn>Dg_2P14d2XD4kMAX,3,WcM8ipVgWHt[O?{vG?JulRmoj%?dmyByJ8$';case"ja":return'&Zu5`f{Wr1*f8n+NHsFDWI0hh4VJ3[~+C&u[4h8yWN""wZr`J-h_(=j9h1:
Y0:_[;a@N6^
%>oj?gBV?)!19:3B4ug
q>G.8K|/4$FO8J!anC@x)yk!2b!gBerMeYEODorl
y,9^
6vwLTw$Fcwovd2Ms~n#XHcj=&:Y7oGO?60uk~8$tcTk`U6Vj6G_)6/70:wlI#dX?~DN&SaX;BRxnM%8kxn-WoMfnKncrl/AD>W
Ok:d-Qw@Qre-sX2?yM+ZoBd(,GUZ<ZLk]g_2#?6J<SUp1D-1&jS9t&yBKva752=!!c1n+7nQrgccs}bsUJa932avsYjv^dkjDUsT01W9v966EhsV7Phe@So)[:uE#(ly`XLbWGG$]&&8^&U-;K2|HGtSHmm|RTC}(`1cN2J}I]]aHsM0rF5VL!qX
y*hqhQcq6(4ZBD6y@)*Bfa:L+u$w}Kdo5:4z!/bN}K3O@C4l43J8=S(g$mM1W/w;sX{tQSf%<nc^NJ`camS3jCQ.n>1/VXLi^6C[EDS7Dm>!fWR`Tl8k1RG_$cBIf=02?<*hbOBP_[TnL51&^!=.IxO8~N5NjheJ:T"#|bQ/uV|*rd.C!iHsV({,tpwQI4OMZ3$s&a!${cSBc_?uZP(t3`0;c+?^
i>I(qvy7d!2Zrj@Lv,-Q6}/Q:q<8wM8[p&>V5Q_]vbti0tvRqE2cNVp`&,7YB!dp%#_Zs<>TjxmB3T!)/|#ER}ktLT":X4BKN(E@8^K|[]&_n+s1%q3<vc$y9SKLo%momYU,?_"",mxl0t*,x/TO)OYheMg1:d*CNW9:X!i"N*pUrf+T,;TLf=w^,pw4a
3>0w,YxVcsB<3b`DEO)<QCsevTLP5ag|;$?Z:
H7J.!%OeTIDv)SPK3@)ld^Ix+FlUg>.~pm&kjbfAd2Bk
_X$n"36sM"^R
G0T]AF"0-UN6mhX*yZ$Xxa4LBsxvF>?4swv8Wn[7=1d,A$
9L7JbdN9+6F-#.nCr)_C_f]F1D9S;7PL_yP]]Jb1PP>1$4[Fn2YAUe6#sYE4)paohEOL/!Uf_<l^yZJP2
(*>&1Qk4m"8l%%mN;GD:(_Ld[o-B#N*,nqrORX_1M+FbhVch0c/9KRVh^(qeV-pPA4[9y6^H4O-2AX[Id>n4P[,6cjXSb.=^yj7mc"i$@=Db=&q_53X"TL6ye!}kO_xL(r&2d7H^EuTm,z&J"/`!>6RuZvG*+nPKRY@n#bg"Pavixl`VDh[yu05Ao(`24+sb&jFnZ]]C?CW=m:uACCZgL;y1Q4{Y&0RaX5D+$@?("BSRu!x<iH$*X8!;aT?$is!jBC~8F#LPy8vLWF!EH(#r
^PCMoe
#u;4sH|6;M.`,nh5toKjbeP^qW,*jEXWl>(;v2hpQ9xrF!aa5Ar_z,xl!ArU}v&jM<R9c%}Hi8_K<,>D4ovv?07Y8@-xjRVu3>xIsb
x{*j7h?;w+"p-fNDCw/wk1)7@z35f,TgM|w@*n/JA,U{=PtQ#?=P$ahV7xY!F]!.)0,yb1w[MkXHMrB_R?om?@tnSb>i8j2"JH0Tf
Q=TfJ1*m.c+5NBxV[a9qW^w,m-88GN,HN7<@dm,c&6?K?][(V?N#8.EpA)G]#*6;6(H2!2hXAXty6a%G@-,J@^W7)$hak<Rx]zL
S3XyrPKvSSQs$.1}pQpetJ)N<%=tlS8Vlsu4EctBH~2j.DmZSn9h7TLqO@AqSJe
Ah[Jml
u]80&14Y{@Z?p%l1p7Z))Iphudy:]IUx*F8a}cVW#`A7N"ek1:(S2*LUs?gx&u`OBJXZB8fvnMD7F9h0:QPfI#FxI+}U+I9!8ww0b>yTp<q%EsB^kF.?w_M,
/1N[-ae}v>AW[:4r3VW/9bSB08g
xF0T**Ck.dQ`.gV#]u)j
[J"$U!9snpxE%4Si0KEE8RH]4`di1pt7$l:D|`07VT@Cv:R3.&6^e^z-?=^#.V1brB}6RdTM,z)viGwEr6Hr#h!y<6pk:M/WW^y5yQ=UP6<;kDs.ao&&.
/Q5w?9i
glNxxDc`
fhE5gF(Tv:0Je#ifiv8&+HHp`(d>%(?Fl}^_<2&c+33Fj$.kTIVzM
Ls?^pVfm]t,Y82xj:X#xU+EH-V$V/qbkO^Fn?6@iSke]CSTmRJg6Qw=gP=`&@Cy2VUO
CNqN4HjkIt-"*CjPyh1
9t9Bhr]C8_4lv0T^yM4r*1t$lXp#r"+=TFO:)"G8[:Eg;.Zm-^KK^tR/48(!Jfefw3s,z#pWvI2jcyG
6rN$($iaOy&#k&atKJ&oe%v1ScW)6aX%jv8*VJmc?9wq_8-&p/Cr5m2WIb_GIcEOApEt$@sS:DA,W<aQ[1Zle7ACMn:03,Lr%H!SxRF2;C@?3^W7.lL!?l3j;o+AbvX%DWD`n^3*jMx!aKP=ciVp#>kcy9YyV{XgNqwg=H+s]LhH_V,eTD(H;I#,<[*;+h2vV{E4NOrZjZcST3q]iF5QL9`/mn^7w5,nwff(k,=bgZy~<aa|QF1o9)o%&[(;8oqkcjw+I%ln+AE[QX(XWFQp)@:SF~==^!Zp%X:_["jp;Z!L$ha&Wt?dnx>qZ&ll"UBf3B1_[*=+I7g.w1dkPl_k;sj
;^kMB|*+Tw5Qnju,ymPzY<X&?-Fk[ugpr`DH-w^a-->E0nuy]E@//D4ToGe6LrULf+rWj:8xl?3/4Z]s"3_^KvQ"/1x=+]^<Y2r3/8&U8cd{)z"nm1r6ytIG%p4-0s_x,.gog7h:#@HiAy?"k,2%m&$|]RLict>"@N%Geor9eUbMk61G]/RJ`kT/9ynx-qc$P(sxBXV>Ib=y8^.O9Usu*O"kF<p:E
sH9msE8zP#
p
cVeFZCmQ>$2
DZ=V)GvW"4Lt1d)c1?q<
TiJEp[BouHj*@V3LUfK=u[P7mIL2pdPpG)g:LQFQ3tbI?bUC%-v<#=caC}L<0C/(sGZ3#x)91HbAfGYf6,K5^~4*U:jO*"Ux$!Bd`aB)[6h#Sjq)`kV&2e4eR+N9)(=oht[;XH%T35L4S[YnkhroxG$+P2EbJ#rd[Av|$|>QtTZAbeQ}VHt6By]DQMSny03#$CpC*pk7IzDh,:9bIL?*d;?},h;m@;$X';case"zh":return'(UF*gg&+n1jkgt=fk"HJic7l7_[.2qk:cO(C2Nsjv)Axd3("%cH)YcUo8Fy"bb{Ql>K0gx&W{UC
PGj7#Eg5<;1k4gJ/O?,da>N^2qKPMFXob_WlSYbs~r;[{lYlWuUp"=OmjkuRuM,g2rdGTO!F-Vf7?ylmx["nN`?,IRbWddWO80`MYd_O;_V?>o:wNy
oPR9wdwi/Rk^M,4R)JgZPz$v2NXq!zXwj!&9yz9>ib%^P@J^m#I4/AwlS+(_j}r|4I2
:}MAP
JM2dPk./:KgN(>)1Vd!9ENWzbDqP6YZ6*3@s,7eE$OFck.FXNt^9aCQkBC,x
z5oxNV4!XU]?D^TIYdM;TV0p4I~.1kFb)=}Fd`GrcvsWMf/ya<h6x+@1XxVtznq!9!FabTC3MK#/a/[!/xD6F;`_<(+Flin_$_X!kmi68QU#bC
37tIxkX#B(i+XPoyR(el:lsJD{n8g:@?RE+$[T?lb]0}+/e$8@yUp_hzr~#8@p@o$:_.DO0SadEaavAXm?7Hv;:SrgK;iy`eFoal3pS):6VL_$KJ.]b13bF>Q%UH%h6u&e0t9acpW<.z

X;"Q992PU.y]O(B1BdY:hnO+e0y&5(D9Q*e[GM7W2{4I7e#9opoh@Ft;iJkG1eb/AQB`w41ng#CZjln")&)
Zf?~7Z&;j
*E^L(r_WP+>,l
dY>(oUw!E(DVKw$rV3
NTUm$S5yO__BBM]r8:+Gg#Q`9r^Yw>[YHI5g/"P11SEASOb?JR[Dt-
:z`:L(^[U%KZ66@$EA=onWJ1lZ?L;Tk~hG]=u%JOXo%G"ld(=&O7Qz.TQ#07MMu8#L83)o6
Bw+!)E3J2C.L;WH@VY.T1Elfg/U5Wf8+@t5K8]JbFT/=NixHGG$X#l8,%5dqnv>A0}5,V=_+I[+~K2Yo:@13@X1-;>Cd0=Ut1O?%t"hih]qb;iB`AxA9`>auj/vOy-u
T@SBjrD{x`wP8&Z{v+s3xc&
Aoz)%Bfe23S<7Qi3p>"qexB06peqv`iF?^3_cG:TduP@s;*0LsJnc!f?,H62$w?^A),t.I`mLD+srRSGp;NrW`:R`44<>N9)/I-Giv_`xB]+w;^W-GI;R1"-$BC:)"Kz*,SC
JRS
g_af(aIPI`~<Cl#r]d?lejl]nE[7y3c$9Ct_)VWd8,2%JY}#oyz/x.TfGLXTY"SrW^hIj-4`,
KiM=XR:=KV[0ax-fZ</[4#y>iClf=0[`x5AuABOwJOdr(nA<C=tP";3`grCwZJ6h"y|(|cCJvW}tbp$t&&a3qm}6*tS=LAuB7E4,]6fD]=uWpg#N{,.^)fjvHYN_c$7
NeYt4M8g;f9deAJsPZMID]pk]NH%cVFe;/7ryJL=)DFz#t^9->>`[Q$Ml%ira<xNyZ@Z>,ER|g:+S#)@`0|5N@dKwgtMJ)Ub7.P[MEB(Nw"t8P"qi?J8:Oo3V
HvgrgZN$)Odapf9@2o-R><[Qv2e8dGxd58>g:1>.yAJuFmu[bASb{_5*G<j0zAyVb^jEhN"ZMuooK_MUxB</#i_)mrf4_yOO^e5=hH%PL5$Wi_]_R%&QC.IKwW&4zd;x8p$)Q)fusI0T~B^;!p;"TS<NJe"7TKlrY`#?q:?Wh/]RNrhfE*uW)F
wF/.;HFv7ZNUuxU2":P+yEH3b*>wLVL0Bwb7L~->JcMO/<_/3zL!V##PJ)5ha}M;Wn+Eggt$-uv)x5GUIS&^0<7mD9+HJ2v]9gItNMy0S)%ZA[(nQ)D+_cK7nkUE@"`rskW
@A?#>Bk};)KU,`%+R3t@;=b)*pe@ScC`ok
}V39EU6%
VwTaS[:JDd._Z$ilx[@1W@8R=Q-cSH0zQy=D!5T~R[jJmxF^5t8{4CD;`<)lizG:
bn6uuk0D/tK0`q6h$7k[/D6sSjRHZ8Ega$W`j[ib)wULS7)HhT.j{.4)Y4Zn(KNf&yoJZP0&(Nc#d)d.uw)EoTA6Rh.uk^td
={.r"PPpuX(J8sv6g(?IE1h9Kj$W<Smg9~=e
ZdcIwSq""gl/*?|_U0>_aBg+&AA2|OkHVH~;UJ7E[Wx:*v$X?lFCK)R4$G3`yv3P7clhzr~.hcOLPa!G3(cmQtpijLPRg`4o$]Ry{pBQ;pR$,p~@Z%A
xji3PFmQ,+2un`p[-KZ?jl1kl8}^"!bK,0g1st=W0&hu}jVV
eg3ibbY^n_0et+o,S!?}xa_l3PY3fwF%4B[2rLnC.!E174_z4`gk=-HrlCvl<;D@IX-V>$:fEQt
m7$rENG,33Ig$kxcj^0k"Y1P(l,,yjsEXo%e[}@YbUy_.Ej5Dgl2B%Vh/U0G>qK-iS1/-S+;@/&(jYs(GjK9#{Zv7BN
W8=blT1?u4p1]Xio!;1yJIg;`=t|c]:u=HgLG>GQeNwdDd-lttWQjf(bB[ecB;>cVlrk`/gVjyyF5J5OU8@&H)
1ku.|T!4vs@lI0Nj]Sn@^PAMtf&(L[^W%t;hH9#Z|c7wu=[=09$M.mk=$n]]G&s"t
h?2I[GoN{XbQhh0+*=?V1q&a(^~E#D3<duxwE)HdRSdoL4xGi&dl&>;mzSco|dLua2BX4TJc
ox!DW|8f>TGzuiT34KHgLQtJ^+kA;__Lro^tli:96)%shGJf+$uS:+]RORT$hOYHWlgQ@6xT*"1~(;/oQq%rlg@PZk2%]|.##hC,1lrdP%509$<A?mLRCZHOMC';case"zh-tw":return'.UF)|g"Wr2=on<CiyEDTol#RxKWb:z!.EN8S70_PQ.a.>`HYk>R?/=D>Ny:O]D{u
BF;R?+F_j
kg%P#E9K:9MhYn^,t7K.c6ZMR1
vo7ucg]gOCpjKp)U45*Z0xJDM*E4Ggk?uiIq2=YR@hoUQ65y89ED$=Ajei3$E1:-QY^l6?6/~*X1*nwC4,j]vIqVe9:/{?8e7l9?,_&0,KTk#k.?ypD-[xHp5uHM096
sjQrN97nUB8szj|xB({rj`4V;,p.K#NLox0arjq_Dd+l6e3?FwdCtx"){sZO~;Gewt]!82g`HjVmx1x&U2c.<GXHGu)].G33loKk=,irfPyV01bw.+W`.8A,:!/r`mDn_y`TPWV7nR
7m4|MXpaPHS:TYq/+:l^HCv)Kgc>5#=412x{4Qt;g]R|KJrqlapY%Rq/iQ`/q1vxLkoUhj<Wpdo)"h
(rlksMRh:+|>yc?
BHfUxFb.*,-@@a_V)8Ky`J$l6?f?EmaO#`wBRE>3l)7N?R%/[#iq{=A-|juTQ).
Kx+4_R>Aa=8DRZpFa:C,(D%`gT2tsdJ
RTuGv,K
I!gHYYKohW,;<-GZqJHO~p}Tq1iS(b@TUmdLHch`uv20m$6[b=&Tu-`TJCmyJWWogh?#UGu7X@oC5*K8]9$KvJ,m:w_KY
!vTjekOIksQmj6B@H?>=?GN@,CLVx.u/Z)%<W%Bq>:Hdx_hn%0zJxkS&Wb79WO7+et~1GnOn1r>hQ%%KK#=mmctyx4lM;;yB$"0z![$,pae73V$/xa4/RD[8+=S%Q@2A4g@!!>LIg9/
R9^..JU)8Qct&#lA!42*=nz/n4Mn~VBq-.[mmM_
faG5^SjHOY*_viq
du$(E2-?+Of]jsF3Iw:UVW"OVxb3eA6J@hwt"qWb]QL$
p,Oc=
B#x+x@8a9[nJA{a.NjhS=
*{7>@Ny&+%naY#gmIOpM6$YRPsjV0Px1l[,p.@)}D-J{2YU3MKw5mV6KA!x>GaS`yu5irW
sNAc%L^w}uYbeOP-|vOq,L_SYKWBp7piQ)wljSWQ[UY
UL2lCkSoPRW_YF~
X41[(uPU!hUG;Skq3kZW#M*oUF:Mq&3*fS|Ex)IWQ:CVc77T{(;REB_y6B!a()}o+(^49HL-9^FpHowg,
I=is,qwDI`65((d8TcUQX&G<oxm]ngPB(".HQ^gbi
k-E?akrL@92$j@A@cnLAN^kccA@i@DN0H^V^wqB(%fqsg+MAM#`5}:JPj90m+#S.Ik|Oxa?m&Ca"ej_9:+1Iptv>t]Xqnce
!])ugB.7
8UN*5gKc)y4u9VaNS4x>:(j5o{f)yvFVF^FBECD]xEf?3Srq^rTiHojrT1>/:/ggDQhG`^8NOk^SqKIKfJRL
]s!oGxry|P6$fd]rO=YbT]@)hC0,`X0e$5b.wE;a@kjz)w2*^(o&H?iM]rfnN(UV|TtDUVwhNydipLj"{c?<yDVw&:8%_#DC1mY=:C3B%rAg`.o#n(b^1Zk6g7OHW+sx:b0=yH0haT7Jh=.F;OHZmA8,=S{ht+&JotHY.dO2sW^$IA1XBY@NdLoku)oIBEBY:>HL
P*k20_H1t{Mx*1-{1m@k//p@#W"=-De48fo/Ux[J*I!!e()d!Ds-aKcxHh(|#$vG104_y*-yW]9A&`IxttXb)*0v?);&U&YE=rUsJ}-u/!7.b~`pLa[Ua>yDiTHr9CbA2bQa&HP9m#
b&3nEPq2aIc>exeCybFJ8)&xDp?O;Aq!H=t(F5[-ysuDlF*7~"{4JiT6@Xdi)r1%[M(C-&x!U-H<t_%_GxI3]-b,7(eO~vjD2mcJ5p;fg?zd{tb)D*kf_"*UQWzLlroCRA^)@G5p]GCT/:3ss!Sh=hV/n&Ve+X>U;@Jdy-!N&^:1xC.9Z9k;R%`J]b6"JEhjl?G4<lL4]/>#<)_y2M
^Kglt71@COksd"0@4QF6qWg^Vy:J%Q*jC;ozCFTSwK4QVw0Tuc$Mkfe"cY+N):%k8ffu:n.JaeCKk_7~>$dAMA>M+jd@n=U+&6qF9l%A97wJ/(vKhC;d8D2GKnB-MW2rNj-mqf^,/&8|;BK]9r%.A;
9!)d.En?w4M_C1^[.8ez)toY?R}Z6I{d57LBZ#MPz@^Myg]d@u5Y!]B2*A-mDDshTIa&[^u4d93rS&Ad|Vy=c>![aO?S51m&k?6Ym6n++^jt}5gWt]?7l*OXh$9QS06,LT:RMuj5MIf$)VplD,{$C!UDFu5f=dbW;.{=;!I79e8n5,>!Q?aPGMRI8,75XL*uPkH1q^&_HWM?;+o-9Czd_XDy!Te[+aAClNr]*t!s_JGhd$kTJ@fl-R}-mXb1#C]yVC!VHGl3OqmORajh>L@N=mZBEbfa:_xJ/g)0t
*CsGPa>J[r.ma]ferEfGWK][ly>[wZgKEmI&ugq`
d|[3cpNc9{LT;?WG_kNX/Eyj,i@?P]es@KBqiA
-vKUb%W=?KZOpL.*UP,UxRx[h6Th3Myk-aMj-nGPex6B0^WH{$B:xg~xB,=lGR<37.;d9OGvCXe(tD~h@AzWD@K-1]GOmW%wz$QQ($`wFPNjU6cN)6RO}8gpxF^;]BeXU2jN-I)aN@b6*%)+.A
)jqRx5[^NKBQOgGio?kd+DU$&5J]Xl
Jhd!Up/>E!
aq;a9~E_9?:6n4M|8{@*@=0{^o/=INGM;EW$gbqk@vh
u`<8ekc{R@
,-AHVy(]^q_?`i&@6AChF4}8nTsfCY/WtwOpp9,%xnz-)2#-k7U_bSm8qdF!(K;YKUrI7cZco3fN]0:IRs:N&';case"ko":return'"Zu0Qg~Z+2M7UwB,.IL;WbOE@ux.xyG4Q"!/q
5>83G#VCe2kaHS{Q0(G"4Tl&"]p!=hv,>t+3%*L2U_#7sd,2U,]mActmX>yUN9z@2E07cSh=mL%Hv3/(Ppu5WKk<"4)[PeSqe6jAp1ts|>}uJB0[G=IxQQh@8rNfv1+6Q5/&+BwJAxz,YID96?f<pbe:z^$h]NjcI^yOr[8JMg{Le$e(N3h*NjQw"h^`rDu&cY>Kgi9E
O_!;FKvBFdev*J]b9?F
Wl_Q+T(<kpau0mOh?9+Vu*1`:/dbRpS3^EqhwCHx>TLqB[F!mhX9%48cA"-_Ky49LwJYuPW2RUR..@MgfLDp7fi@<@PYptlt.f6Vcg
wNJde;4nj`|]1Cqc36S=+_]m;0|b_CHr7C?qF(u2_M3@zL+]1y9JA)sM`MLohOfl"si&<PK67.f1+u,"dnd&=JBlvci&yuLb;b`659d[TrAn_>Ao)npb,OVN
*V#$*^uuF]rNY}$fpv5}Gtd))!V)5%37Z4?::BCo:#(C"#9%:U(Lk`mpl00$yP`Yqa
W".8hlA5J(hOiDQYm>]*_B^@l",-VDx[(7>"uApV_?)"/CITq-15xm;u}e76I!bSTq7"41qbfA[s6$No;wF"q8{o*i5MW*.uqN--=-_.Jr|2T[Ffb`OL]-VtJ.x^5F$C)`eZHgkN}9LnER8V/@$^?=N#cW2TDLUn"uH6GNoO<&*XKsl.Nbdk
s{!=@JHoj[s2hi%pH{l[M9HH+l/ubKWvUyMqrenfT43r@p7O:,2v##;Np#-X;i._J>/E[K5zJLDz$:L64ni_w=Sd*Oq1&f$<Ty%,c"M"bkW:mv+R2/jTKkPJ<96Jd1br$@Wmfr672bFadNXqfCcM:Ps>TqKyvDD
(DT~guo<jBonE}n*NB-4G6byIKAwVY;&-oKXn[SC"x[Uf!%b*B&8J3bhC5r,QWI"LvS1=B=|,|=K6#M@O#uv-xURgHC>ZE8MFmtw.>(hAE.Y*RBztne19}
-!#.2pVS@5Z-Bb7Wk4r<Ht
O95zv225GNG,q9+bICfd>/8WNOy+6O(b7`1k^n[Ns+$5tFixMVCq)^"W"A`RL>p^:,&nRD;eAoY)<=4q,zU~:#sHL^cyn%T*2RYbvKyxn{7}G%Hfo&s(IpwkMtd+9p-L0^5IWsti&J]o^$e/9Hwv=7g36k@-]/%vWPJ~Rn==73^;1KY?Kwh=PKc7FP@?UV(n*_MQ)vai18_lP"K^Bd^O]89#$F:JkI]>-8u8,mM%*KyGk{IS=@w3&h/L*$oguEfjRYt!bj5PO)4ai_!c>1XR-[*!(&Yv<Xx.FvcDS&cCki%#@qNMZl/;"+egWr$+uoM,FGS&shD5cYfr0N,ZOO8T>x4lrj;P*smwgc+c.w5e.ZjytV"?sSy?-[ipl<4^musTqZ4w^Bt=d3=h,Z4.>bm9vU4WHQM=m*J/y?_4y43{-RloyQ5,qC)KUL4?io9tO.C]"c-,l}e8NeaZS
s*HhIf8b(yj6^CV*K
IXgIN[w95VTM]EX&mLk^:aYmQ0).W0:,,7KtAVG6`$n<[kM"MRpf`<5N3JeqE,"cU2dyE]U)BJSFmE)^;3V%vzZ#4|2uB275>e--I?
a(E;/wp00(xjp.nH`>y[KHVO>+CqA(:3c7}XUIb%h;j/n0oz"(%bypdOX3g:ql52~XBks"LcBF2G|>@$~doT]ul?oK8C&>LToU&vOFF;Bg4D,%E4DFDc.1MBtw^es[GZ~Ey5DkaN+En%8q_.0M,u3ld+Jh?kis.Y!oiXq#EV#T
OYOb_jG~jn+<ogkg%)HGLK
XJo*5oz[74ZK&%|x&(JTtjj<%0a;oad[a]zT-W_,2y-Iwr,t2DC(|dyVI>pXJ>a1fBYP&FcGt?KEeaXIQHa(H0Pb]fR0)%+Lif9w0lUGT;!f,OUSzmNUy
=S5j[+NO5K-.
X/jBJzluSpvr-+qAptJO,O7&Zym}^_.;DRYIShXu!EqmX.t^J-@fCd`N;[aIyK[tl=@|#N<WW[B9@{ZWj@"y?W!#Je`MUYB5@W0dw;/yeyvt.FwpE%]Xd35Mjv;^`5n>8Gr_;8m=x`e&%Jh@V-r+$0a3Hr]"Y~RV!GWi6[
Q;oelYq0Kg8`:42^G[wM>@f-5l;A=1$Kxx[LW-!g1.<!%"?YrXCb}Y/Z&MFP4R26NRTY]Y/ep<8FmxP:{rYbFuHX4KlBR>vL+M
<eIM*rN}CY[LQ.;Fc6vvoNwKvKec44);/#0N7rhVr"BWn]=ibH!w&LP4Yj`#3"w(iRf;q^+Q&*[O*&r-:kvmHMa0&)vNs;<RCVc.$LWe]$9+,%2jbG@:B{EZWM9NYDhX0eZMHQ
Dm1.LH7Rvfi,Rq2Jg
/NIZNd&PGq[sMlPk=O3</a~+$(M=9JM)JbA^OQYHObCIaQ82N!"Abphq=<jIwEn`J(km[Qi7<F0D3*gKCp.Sg7Ba;i=9wkli%x>8XWG"osB%,qtxoo<Ich#i0VK/2x28.[>Z
,Dv#eNo!(?WzXt*(UCBtc{@!&{6Tw%mUuP3XAOhA2.psfKQtyB9y:LGoxPRRH;H
>$
OOpAMg~?3ZE[2khsn^RvAZl`K!H;CRu:&^;Dc0|`431quBm7aCN3s0f`;bU-P/Vm]m&+d
~T`ud
2sgZ5AZD*2-A4vqPCVI>y9t[rSTG(GRW8x|(ONx6H/`[1o~mLY&)8v-YLTPA-PLPFp(Kc7(^(pQ1SW{j"0=&+<ggZQZ;=rflZ8]?^i+`bgcs#T#<>1iFg"Ji=JS.#H:fl<!#F#1^u3yn^[wQ)9tbQiqj)Rk$16</B-9O/tX#-U|Wx2"me/Rx=>Ck]8h1hj#y+G.cr`%q~a~
3RZP-$0,iks=l<=ewr:&gu30OgD?p4Bx=R~Wu;rfF[7I5OYk%Tk#K&+wjv5NJff4.Q"[=)C;C/RYqLG$<$L_ihXg,Czb9UxXtQI2O2iwB';}return"";}$pl=LANG.crc32(get_compressed(LANG));$ol=$_SESSION["translations"];if(!is_string($ol)||$_SESSION["translations_version"]!=$pl){$ol=decompress_string(get_compressed(LANG),(LANG!="en"?decompress_string(get_compressed("en")):""));$_SESSION["translations"]=$ol;$_SESSION["translations_version"]=$pl;}Lang::$translations=[];foreach(explode("\n",$ol)as$X)Lang::$translations[]=(strpos($X,"\t")?explode("\t",$X):$X);abstract
class
SqlDb{static$instance;static$untrusted=false;var$extension;var$flavor='';var$server_info;var$affected_rows=0;var$info='';var$errno=0;var$error='';protected$multi;abstract
function
attach(array$O,$Vl,$F);abstract
function
quote($R);abstract
function
select_db($ac);abstract
function
query($I,$Al=false);function
multi_query($I){return$this->multi=$this->query($I);}function
store_result(){return$this->multi;}function
next_result(){return
false;}function
inTransaction(){return
false;}function
begin(){return!!$this->query("BEGIN");}function
commit(){return!!$this->query("COMMIT");}function
rollback(){return!!$this->query("ROLLBACK");}}if(extension_loaded('pdo')){abstract
class
PdoDb
extends
SqlDb{protected$pdo;function
dsn($Lc,$Vl,$F,array$uh=[],$pb='PDO'){$uh[\PDO::ATTR_ERRMODE]=\PDO::ERRMODE_SILENT;$uh[\PDO::ATTR_STATEMENT_CLASS]=['Adminer\PdoResult'];try{$this->pdo=new$pb($Lc,$Vl,$F,$uh);}catch(\Exception$kd){return$kd->getMessage();}$this->server_info=@$this->pdo->getAttribute(\PDO::ATTR_SERVER_VERSION);return'';}function
quote($R){return$this->pdo->quote($R);}function
query($I,$Al=false){$J=adminer()->executeQuery($I,function()use($I){return$this->pdo->query($I);});$this->error="";if(!$J)return$this->store_error(false);$this->store_result($J);return$J;}private
function
store_error($K){if(!$K){list(,$this->errno,$this->error)=$this->pdo->errorInfo();if(!$this->error)$this->error=lang(32);}return$K;}function
store_result($J=null){if(!$J){$J=$this->multi;if(!$J)return
false;}if($J->columnCount()){$J->num_rows=$J->rowCount();return$J;}$this->affected_rows=$J->rowCount();return
true;}function
next_result(){$J=$this->multi;if(!is_object($J))return
false;$J->_offset=0;return@$J->nextRowset();}function
inTransaction(){return$this->pdo->inTransaction();}function
begin(){return$this->store_error(adminer()->executeQuery("BEGIN",function(){return$this->pdo->beginTransaction();}));}function
commit(){return!$this->pdo->inTransaction()||$this->store_error(adminer()->executeQuery("COMMIT",function(){return$this->pdo->commit();}));}function
rollback(){return!$this->pdo->inTransaction()||$this->store_error(adminer()->executeQuery("ROLLBACK",function(){return$this->pdo->rollBack();}));}}class
PdoResult
extends
\PDOStatement{var$_offset=0,$num_rows;function
fetch_assoc(){return$this->fetch_array(\PDO::FETCH_ASSOC);}function
fetch_row(){return$this->fetch_array(\PDO::FETCH_NUM);}private
function
fetch_array($Bg){$K=$this->fetch($Bg);return($K?array_map([$this,'normalize'],$K):$K);}private
function
normalize($X){if(is_bool($X))return(JUSH=='pgsql'?($X?"t":"f"):+$X);if(PHP_VERSION_ID<70100&&is_float($X)&&is_finite($X)){for($vi=15;$vi<17;$vi++){$K=sprintf("%.$vi"."G",$X);if((float)$K===$X)return$K;}return
sprintf("%.17G",$X);}return(is_resource($X)?stream_get_contents($X):$X);}function
fetch_field(){return(object)$this->getColumnMeta($this->_offset++);}function
seek($hh){for($r=0;$r<$hh;$r++)$this->fetch();}}}function
add_driver($s,$B){SqlDriver::$drivers[$s]=$B;}function
get_driver($s){return
SqlDriver::$drivers[$s];}abstract
class
SqlDriver{static$instance;static$drivers=[];static$extensions=[];static$jush;static$passwords=true;static$serverSchemes=[];static$serverPorts=[];static$serverSocket=false;static$serverPath=false;static$serverFile=false;protected$conn;protected$types=[];var$delimiter=";";var$insertFunctions=[];var$editFunctions=[];var$unsigned=[];var$fulltextOperator="AGAINST";var$functions=[];var$grouping=[];var$onActions="RESTRICT|NO ACTION|CASCADE|SET NULL|SET DEFAULT";var$partitionBy=[];var$inout="IN|OUT|INOUT";var$enumLength="'(?:''|[^'\\\\]|\\\\.)*'";var$generated=[];var$primary="";var$query="";static
function
jushModule(){return"";}static
function
jushAutocomplete(array$U,$mk){$Lk=[];foreach($U
as$S=>$Q){if(!$Q["dependent"])$Lk[$S]=[];}foreach(driver()->allFields()as$S=>$l){foreach($l
as$k)$Lk[$S][]=$k["field"];}return"jush.autocompleteSql('".idf_escape("")."', ".json_encode($Lk).", ".json_encode($mk).")";}static
function
connect($O,$Vl,$F){if(static::$serverFile)$bi=server_parts(["path"=>$O]);else{$bi=parse_server($O);if(!$bi||($bi["scheme"]&&!in_array($bi["scheme"],static::$serverSchemes))||($bi["socket"]&&!static::$serverSocket)||($bi["path"]&&!static::$serverPath)||(substr($bi["host"],0,1)=="/"&&!static::$serverSocket))return
lang(33);if($bi["port"]!=""&&($bi["port"]>65535||($bi["port"]<1024&&!in_array($bi["port"],static::$serverPorts))))return
lang(34);}$Db=new
Db;return($Db->attach($bi,$Vl,$F)?:$Db);}static
function
disconnect(){}function
__construct(Db$Db){$this->conn=$Db;}function
types(){return
call_user_func_array('array_merge',array_values($this->types));}function
structuredTypes(){return
array_map('array_keys',$this->types);}function
enumLength(array$k){}function
unconvertFunction(array$k){}function
select($S,array$N,array$Z,array$q,array$D=[],$y=1,$E=0,$Ai=false){$kf=(count($q)<count($N));$I=adminer()->selectQueryBuild($N,$Z,$q,$D,$y,$E);if(!$I)$I="SELECT".limit(($_GET["page"]!="last"&&$y&&$q&&$kf&&JUSH=="sql"?"SQL_CALC_FOUND_ROWS ":"").implode(", ",$N)."\nFROM ".table($S),($Z?"\nWHERE ".implode(" AND ",$Z):"").($q&&$kf?"\nGROUP BY ".implode(", ",$q):"").($D?"\nORDER BY ".implode(", ",$D):""),$y,($E?$y*$E:0),"\n");$this->query=$I;$jk=microtime(true);$K=$this->conn->query($I,(!$y&&!$Ai?1:0));if($Ai)echo
adminer()->selectQuery($I,$jk,!$K);return$K;}function
delete($S,$Ii,$y=0){$I="FROM ".table($S);return
queries("DELETE".($y?limit1($S,$I,$Ii):" $I$Ii"));}function
update($S,array$P,$Ii,$y=0,$Ej="\n"){$bm=[];foreach($P
as$w=>$X)$bm[]="$w = $X";$I=table($S)." SET$Ej".implode(",$Ej",$bm);return
queries("UPDATE".($y?limit1($S,$I,$Ii,$Ej):" $I$Ii"));}function
insert($S,array$P){return
queries("INSERT INTO ".table($S).($P?" (".implode(", ",array_keys($P)).")\nVALUES (".implode(", ",$P).")":" DEFAULT VALUES").$this->insertReturning($S));}function
insertReturning($S){return"";}function
insertUpdate($S,array$M,array$zi){foreach($M
as$P){$Z=[];foreach($P
as$w=>$X){if(isset($zi[idf_unescape($w)]))$Z[]="$w = $X";}if(!($Z&&$this->update($S,$P," WHERE ".implode(" AND ",$Z))&&$this->conn->affected_rows)&&!$this->insert($S,$P))return
false;}return
true;}function
begin(){remember_query("BEGIN");return$this->conn->begin();}function
commit(){remember_query("COMMIT");return$this->conn->commit();}function
rollback(){remember_query("ROLLBACK");return$this->conn->rollback();}function
slowQuery($I,$Zk){}function
operators($Ak){return[];}function
convertSearch($t,array$X,array$k){return$t;}function
value($X,array$k){return(method_exists($this->conn,'value')?$this->conn->value($X,$k):$X);}function
quoteBinary($nj){return
q($nj);}function
md5($d,array$k){}function
typeName(\stdClass$k){return(isset($k->native_type)?$k->native_type:"");}function
warnings(){}function
errorLine($I){return
0;}function
tableHelp($B,$nf=false){}function
inheritsFrom($S){return[];}function
inheritedTables($S){return[];}function
partitionsInfo($S){return[];}function
hasCStyleEscapes(){return
false;}function
hasEstimatedRows(){return
false;}function
isSystem($h,$oj=""){return
information_schema($h,$oj);}function
lineComment(){return"--";}function
engines(){return[];}function
supportsIndex(array$T){return!is_view($T);}function
supportsAlterIndex(array$T){return
true;}function
supportsAlterTable(array$Ak){return
true;}function
indexAlgorithms(array$Ak){return[];}function
indexOpclasses(){return[];}function
shadowTables($S){return[];}function
routineTriggers($B){return[];}function
fulltextSql($B,array$u,$I,$Va){return"MATCH (".implode(", ",array_map('Adminer\idf_escape',$u["columns"])).") AGAINST (".q($I).($Va?" IN BOOLEAN MODE":"").")";}function
checkConstraints($S){return
get_key_vals("SELECT c.CONSTRAINT_NAME, CHECK_CLAUSE
FROM INFORMATION_SCHEMA.CHECK_CONSTRAINTS c
JOIN INFORMATION_SCHEMA.TABLE_CONSTRAINTS t
	ON c.CONSTRAINT_SCHEMA = t.CONSTRAINT_SCHEMA AND c.CONSTRAINT_NAME = t.CONSTRAINT_NAME".($this->conn->flavor=='maria'?" AND c.TABLE_NAME = ".q($S):"")."
WHERE c.CONSTRAINT_SCHEMA = ".q($_GET["ns"]!=""?$_GET["ns"]:DB)."
AND t.TABLE_NAME = ".q($S).(JUSH=="pgsql"?"
AND CHECK_CLAUSE NOT LIKE '% IS NOT NULL'":""),$this->conn);}function
allFields(){$K=[];if(JUSH!='sql'&&JUSH!='mssql'){foreach(tables_list()as$S=>$V)$K[$S]=array_values(fields($S));}elseif(DB!=""){foreach(get_rows("SELECT c.TABLE_NAME AS tab, c.COLUMN_NAME AS field, c.IS_NULLABLE AS nullable,
	c.DATA_TYPE AS type, c.CHARACTER_MAXIMUM_LENGTH AS length,
	".(JUSH=='sql'?"c.COLUMN_KEY = 'PRI'":"k.COLUMN_NAME")." AS ".idf_escape("primary")."
FROM INFORMATION_SCHEMA.COLUMNS c".(JUSH=='sql'?"":"
LEFT JOIN INFORMATION_SCHEMA.TABLE_CONSTRAINTS t ON c.TABLE_SCHEMA = t.TABLE_SCHEMA AND c.TABLE_NAME = t.TABLE_NAME AND t.CONSTRAINT_TYPE = 'PRIMARY KEY'
LEFT JOIN INFORMATION_SCHEMA.KEY_COLUMN_USAGE k
	ON t.CONSTRAINT_SCHEMA = k.CONSTRAINT_SCHEMA AND t.CONSTRAINT_NAME = k.CONSTRAINT_NAME AND c.TABLE_SCHEMA = k.TABLE_SCHEMA AND c.TABLE_NAME = k.TABLE_NAME AND c.COLUMN_NAME = k.COLUMN_NAME")."
WHERE c.TABLE_SCHEMA = ".q($_GET["ns"]!=""?$_GET["ns"]:DB)."
ORDER BY c.TABLE_NAME, c.ORDINAL_POSITION",$this->conn)as$L){$L["null"]=($L["nullable"]=="YES");$K[$L["tab"]][]=$L;}}return$K;}}add_driver("sqlite","SQLite");define('Adminer\DRIVER',"sqlite");if(class_exists("SQLite3")&&$_GET["ext"]!="pdo"){abstract
class
SqliteDb
extends
SqlDb{var$extension="SQLite3";private$link;function
attach(array$O,$Vl,$F){$this->link=new
\SQLite3($O["path"]);if(method_exists($this->link,'setAuthorizer'))$this->link->setAuthorizer([$this,'authorize']);$em=\SQLite3::version();$this->server_info=$em["versionString"];return'';}function
query($I,$Al=false){$J=adminer()->executeQuery($I,function()use($I){return@$this->link->query($I);});$this->error="";if(!$J){$this->errno=$this->link->lastErrorCode();$this->error=$this->link->lastErrorMsg();return
false;}elseif($J->numColumns())return
new
Result($J);$this->affected_rows=$this->link->changes();return
true;}function
quote($R){return(is_utf8($R)?"'".$this->link->escapeString($R)."'":"x'".bin2hex($R)."'");}}class
Result{var$num_rows;private$result,$offset=0;function
__construct($J){$this->result=$J;}function
fetch_assoc(){return$this->result->fetchArray(SQLITE3_ASSOC);}function
fetch_row(){return$this->result->fetchArray(SQLITE3_NUM);}function
fetch_field(){$_l=[1=>"integer","real","text","blob","null"];$d=$this->offset++;return(object)["name"=>$this->result->columnName($d),"native_type"=>$_l[$this->result->columnType($d)],];}}}elseif(extension_loaded("pdo_sqlite")){abstract
class
SqliteDb
extends
PdoDb{var$extension="PDO_SQLite";function
attach(array$O,$Vl,$F){$K=$this->dsn(DRIVER.":".$O["path"],"","",[],(class_exists('Pdo\Sqlite')?'Pdo\Sqlite':'PDO'));if(!$K&&method_exists($this->pdo,'setAuthorizer'))$this->pdo->setAuthorizer([$this,'authorize']);return$K;}function
quote($R){return(is_utf8($R)?parent::quote($R):"x'".bin2hex($R)."'");}function
store_result($J=null){$oa=$this->affected_rows;$K=parent::store_result($J);if(!$J&&$K===true)$this->affected_rows=$oa;return$K;}}}if(class_exists('Adminer\SqliteDb')){class
Db
extends
SqliteDb{private$attaching=false;private$total_changes=0;function
attach(array$O,$Vl,$F){parent::attach($O,$Vl,$F);$this->total_changes=0;$this->query("PRAGMA foreign_keys = 1");$this->query("PRAGMA busy_timeout = 500");return'';}function
query($I,$Al=false){$K=parent::query($I,$Al);if($this->affected_rows){$J=parent::query("SELECT total_changes()");$L=($J?$J->fetch_row():false);if($L){if($L[0]==$this->total_changes)$this->affected_rows=0;$this->total_changes=$L[0];}}return$K;}function
select_db($m){if(preg_match('~^file:~',$m)&&!check_sqlite_name($m))return
false;$I="ATTACH ".$this->quote(preg_match("~(^[/\\\\]|:)~",$m)?$m:dirname($_SERVER["SCRIPT_FILENAME"])."/$m")." AS a";$this->attaching=true;$Ea=is_readable(file_from_uri($m))&&$this->query($I);$this->attaching=false;if($Ea)return!self::attach(server_parts(["path"=>$m]),'','');return
false;}function
authorize($fa,$za){return($fa!=24||$za===''||$this->attaching?0:1);}}}class
Driver
extends
SqlDriver{static$extensions=["SQLite3","PDO_SQLite"];static$jush="sqlite";static$passwords=false;static$serverFile=true;protected$types=[["integer"=>0,"real"=>0,"numeric"=>0,"text"=>0,"blob"=>0]];var$insertFunctions=["date"=>"current_date","time"=>"current_timestamp",];var$editFunctions=["^(?!.*(char|clob|text|blob))."=>"+/-","char|clob|text"=>"||",];var$fulltextOperator="MATCH";var$functions=["hex","length","lower","round","unixepoch","upper"];var$grouping=["avg","count","count distinct","group_concat","max","min","sum"];function
operators($Ak){$K=["=","<",">","<=",">=","!=","&","LIKE","LIKE %%","IN","BETWEEN","IS NULL","NOT LIKE","NOT IN","IS NOT NULL"];if(preg_match('~^fts\d+$~i',(string)idx($Ak,"Engine")))$K[]="MATCH";$K[]="SQL";return$K;}static
function
connect($O,$Vl,$F){return
parent::connect(":memory:","","");}function
__construct(Db$Db){parent::__construct($Db);if(min_version(3.31,0,$Db))$this->generated=["STORED","VIRTUAL"];if(min_version(3.37,0,$Db))$this->types[0]["any"]=0;}function
structuredTypes(){return
array_keys($this->types[0]);}function
quoteBinary($nj){return"x".q(bin2hex($nj));}function
typeName(\stdClass$k){$K=strtolower(idx((array)$k,'sqlite:decl_type',parent::typeName($k)));return
idx(["string"=>"text","double"=>"real"],$K,$K);}function
engines(){$K=["table"];if(min_version("3.8.2")){if(min_version(3.37)){$K[]="STRICT";$K[]="STRICT, WITHOUT ROWID";}$K[]="WITHOUT ROWID";}return$K;}private
function
isVirtual(array$T){$Zc=$T["Engine"];return$Zc!=""&&!in_array($Zc,array_merge(["view"],$this->engines()));}function
supportsIndex(array$T){return!is_view($T)&&!$this->isVirtual($T);}function
supportsAlterIndex(array$T){return$this->supportsIndex($T);}function
supportsAlterTable(array$Ak){return!$this->isVirtual($Ak);}function
shadowTables($S){$K=[];if(min_version(3.37)){foreach(get_vals("SELECT name FROM pragma_table_list WHERE schema = 'main' AND type = 'shadow' ORDER BY name")as$B){if(preg_match('(^'.preg_quote($S).'_[^_]*$)',$B))$K[]=["table"=>$B,"ns"=>""];}}return$K;}function
fulltextSql($B,array$u,$I,$Va){return
idf_escape($B)." MATCH ".q($I);}function
insertUpdate($S,array$M,array$zi){$bm=[];foreach($M
as$P)$bm[]="(".implode(", ",$P).")";return
queries("REPLACE INTO ".table($S)." (".implode(", ",array_keys(reset($M))).") VALUES\n".implode(",\n",$bm));}function
tableHelp($B,$nf=false){if(preg_match('~^sqlite_(seq|stat.)~',$B,$A))return"fileformat2.html#$A[1]tab";if(preg_match('~^sqlite(_temp)?_(master|schema)$~',$B))return"schematab.html";}function
checkConstraints($S){$Ob=get_val("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".q($S),0,$this->conn);preg_match_all('~\s(?:CONSTRAINT\s+("(?:[^"]|"")*"|`(?:[^`]|``)*`|\[[^]]*]|\S+)\s+)?CHECK\s*(\(((?>[^()]+)|(?2))*\))~',$Ob,$Xf,PREG_SET_ORDER);$K=[];foreach($Xf
as$A){$qb=trim(substr($A[2],1,-1));$K[$A[1]!=""?idf_unescape($A[1]):$qb]=$qb;}return$K;}function
allFields(){$K=[];if(min_version(3.16)){$M=get_rows('SELECT m.name AS tab, p.name AS field, p.type, p."notnull", p.pk AS '.idf_escape("primary")."
FROM sqlite_master m, pragma_table_".(min_version(3.31)?"x":"")."info(m.name) p
WHERE m.type IN ('table', 'view')".(min_version(3.31)?"
AND p.hidden != 1":"").(min_version(3.37)?"
AND m.name NOT IN (SELECT name FROM pragma_table_list WHERE type = 'shadow')":"")."
ORDER BY (m.name LIKE 'sqlite_%'), m.name, p.cid",$this->conn);foreach($M
as$L){$L["type"]=type_affinity($L["type"]);$L["null"]=!$L["notnull"];$K[$L["tab"]][]=$L;}}else$K=parent::allFields();return$K;}}function
idf_escape($t){return'"'.str_replace('"','""',$t).'"';}function
table($t){return
idf_escape($t);}function
get_databases($Md){return[];}function
limit($I,$Z,$y,$hh=0,$Ej=" "){return" $I$Z".($y?$Ej."LIMIT $y".($hh?" OFFSET $hh":""):"");}function
limit1($S,$I,$Z,$Ej="\n"){return(preg_match('~^INTO~',$I)||get_val("SELECT sqlite_compileoption_used('ENABLE_UPDATE_DELETE_LIMIT')")?limit($I,$Z,1,0,$Ej):" $I WHERE rowid = (SELECT rowid FROM ".table($S).$Z.$Ej."LIMIT 1)");}function
db_collation($h,array$ub){return
get_val("PRAGMA encoding");}function
logged_user(){return
get_current_user();}function
virtual_module($bk){return(preg_match('~^CREATE\s+VIRTUAL\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?(?:"[^"]*+"|`[^`]*+`|\[[^\]]*+\]|[^\s(]+)\s+USING\s+([a-z0-9_]+)~i',$bk,$A)?$A[1]:"");}function
parse_comments($bk){$K=[];if(virtual_module($bk)!="")return$K;preg_match_all('~\'(?:[^\']|\'\')*\'|"(?:[^"]|"")*"|`(?:[^`]|``)*`|\[[^]]*]|--[^\n]*|/\*.*?\*/|[(),\n]|[^-/\'"`[(),\n]+|[-/]~s',$bk,$Xf);$mc=0;$Pg=[];$Cf="";$Ug=true;foreach($Xf[0]as$hl){if(preg_match('~^--~',$hl)){if($mc==1&&!$Ug){$B=($Cf=="("?"":($Cf==","?idx($Pg,count($Pg)-2):end($Pg)));if(is_string($B))$K[$B]=trim(substr($hl,2));}}elseif($hl=="\n")$Ug=true;elseif(trim($hl)!=""&&!preg_match('~^/\*~',$hl)){$Ug=false;$Cf=($mc==1&&$hl==","?",":($mc==0&&$hl=="("?"(":""));if($Cf)$Pg[]=false;elseif($mc==1&&end($Pg)===false&&$hl!="("&&$hl!=")"){$Mi=preg_match('~^[\'"`[]~',$hl);$rm=($Mi?idf_unescape($hl):preg_replace('~\s.*~s','',trim($hl)));$Pg[count($Pg)-1]=($Mi||!preg_match('~^(CONSTRAINT|PRIMARY|UNIQUE|CHECK|FOREIGN)$~i',$rm)?$rm:null);}$mc+=($hl=="("?1:($hl==")"?-1:0));}}return$K;}function
tables_list(){return
get_key_vals("SELECT name, type FROM sqlite_master WHERE type IN ('table', 'view')".(min_version(3.37)?" AND name NOT IN (SELECT name FROM pragma_table_list WHERE type = 'shadow')":"")."
ORDER BY (name LIKE 'sqlite_%'), name");}function
count_tables(array$g){return[];}function
db_status(){$Mh=get_val("PRAGMA page_size");$Vd=get_val("PRAGMA freelist_count")*$Mh;return["Data_length"=>get_val("PRAGMA page_count")*$Mh-$Vd,"Index_length"=>0,"Data_free"=>$Vd,];}function
table_status($B="",$xd=false){$K=[];$M=[];if(!$xd&&$B==""){connection()->query("PRAGMA optimize = 0x10002");$M=get_key_vals("SELECT tbl, MAX(CAST(stat AS integer)) FROM sqlite_stat1 GROUP BY tbl");}foreach(get_rows("SELECT name AS Name, type AS Engine, sql, 'rowid' AS Oid, '' AS Auto_increment".(min_version(3.37)?", name IN (SELECT name FROM pragma_table_list WHERE type = 'shadow') AS dependent":"")." FROM sqlite_master WHERE type IN ('table', 'view') ".($B!=""?"AND name = ".q($B):"ORDER BY (name LIKE 'sqlite_%'), name"))as$L){if($L["Engine"]=="table"){$bk=preg_replace('~(?:\s|--[^\n]*|/\*.*?\*/)+$~s','',$L["sql"]);$tk=preg_replace('~.*\)~s','',$bk);$L["Engine"]=virtual_module($L["sql"])?:(implode(", ",array_filter([(preg_match('~\bSTRICT\b~i',$tk)?"STRICT":0),(preg_match('~\bWITHOUT\s+ROWID\b~i',$tk)?"WITHOUT ROWID":0),]))?:"table");$L["Comment"]=idx(parse_comments($L["sql"]),"","");}unset($L["sql"]);$L["Rows"]=idx($M,$L["Name"],0);$K[$L["Name"]]=$L;}if(!$xd){foreach(get_rows("SELECT * FROM sqlite_sequence".($B!=""?" WHERE name = ".q($B):""),null,"")as$L)$K[$L["name"]]["Auto_increment"]=$L["seq"];}return$K;}function
is_view(array$T){return$T["Engine"]=="view";}function
fk_support(array$T){return!get_val("SELECT sqlite_compileoption_used('OMIT_FOREIGN_KEY')");}function
type_affinity($V){$V=strtolower($V);return(preg_match('~int~i',$V)?"integer":(preg_match('~char|clob|text~i',$V)?"text":(preg_match('~blob~i',$V)?"blob":(preg_match('~real|floa|doub~i',$V)?"real":(preg_match('~any~i',$V)?"any":"numeric")))));}function
fields($S){$K=[];$bk=get_val("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".q($S));$Ci=["select"=>1,"where"=>1,"order"=>1];if(!preg_match('~^sqlite(_temp)?_(master|schema)$~',$S))$Ci+=["insert"=>1,"update"=>1];$Xd=preg_match('~^fts\d+$~i',virtual_module($bk));$_b=parse_comments($bk);foreach(get_rows("PRAGMA table_".(min_version(3.31)?"x":"")."info(".table($S).")")as$L){if($L["hidden"]==1)continue;$B=$L["name"];$V=strtolower($L["type"]);$i=$L["dflt_value"];preg_match('~^(.+?)\s*(?:\((.*)\))?$~s',$V,$bi);$Mi=preg_match("~^'(?:[^']|'')*'$~",$i);$K[$B]=["field"=>$B,"type"=>($Xd?"text":($bi?$bi[1]:type_affinity($V))),"full_type"=>$V,"length"=>($Xd?"":idx($bi,2,"")),"default"=>($Mi?idf_unescape($i):($i=="NULL"?null:$i)),"default_sql"=>($i!==null&&!$Mi&&$i!="NULL"&&!is_numeric($i)),"null"=>!$L["notnull"],"privileges"=>$Ci,"primary"=>$L["pk"],"comment"=>idx($_b,$B,""),];if($L["pk"]&&preg_match('~\bAUTOINCREMENT\b~i',$bk))$K[$B]["auto_increment"]=true;}$t='[(,]\s*(("[^"]*+")+|[a-z0-9_]+)';$cj='(?:[^,()\']|\'[^\']*+\'|\([^)]*+\))*?';preg_match_all('~'.$t.'\s+text\b'.$cj.'COLLATE\s+(\'[^\']+\'|[a-z0-9_]+)~i',$bk,$Xf,PREG_SET_ORDER);foreach($Xf
as$A){$B=idf_unescape($A[1]);if($K[$B])$K[$B]["collation"]=trim($A[3],"'");}preg_match_all('~'.$t.'\s'.$cj.'GENERATED\s+ALWAYS\s+AS\s*\((.+?)\)\s+(STORED|VIRTUAL)~i',$bk,$Xf,PREG_SET_ORDER);foreach($Xf
as$A){$B=idf_unescape($A[1]);if($K[$B]){$K[$B]["default"]=$A[3];$K[$B]["generated"]=strtoupper($A[4]);}}return$K;}function
indexes($S,$f=null){$f=connection($f);$K=[];$bk=get_val("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ".q($S),0,$f);if(preg_match('~^fts\d+$~i',virtual_module($bk)))return[$S=>["type"=>"FULLTEXT","columns"=>array_keys(fields($S)),"lengths"=>[],"descs"=>[]]];if(preg_match('~\bPRIMARY\s+KEY\s*\((([^)"]+|"[^"]*"|`[^`]*`)++)~i',$bk,$A)){$K[""]=["type"=>"PRIMARY","columns"=>[],"lengths"=>[],"descs"=>[]];preg_match_all('~((("[^"]*+")+|(?:`[^`]*+`)+)|(\S+))(\s+(ASC|DESC))?(,\s*|$)~i',$A[1],$Xf,PREG_SET_ORDER);foreach($Xf
as$A){$K[""]["columns"][]=idf_unescape($A[2]).$A[4];$K[""]["descs"][]=(preg_match('~DESC~i',$A[5])?'1':null);}}if(!$K){foreach(get_rows("PRAGMA table_info(".table($S).")",$f)as$L){if($L["pk"])$K[""]=["type"=>"PRIMARY","columns"=>[$L["name"]],"lengths"=>[],"descs"=>[null]];}}$ik=get_key_vals("SELECT name, sql FROM sqlite_master WHERE type = 'index' AND tbl_name = ".q($S),$f);foreach(get_rows("PRAGMA index_list(".table($S).")",$f)as$L){$B=$L["name"];$u=["type"=>($L["unique"]?"UNIQUE":"INDEX")];$u["lengths"]=[];$u["descs"]=[];foreach(get_rows("PRAGMA index_info(".idf_escape($B).")",$f)as$lj){$u["columns"][]=$lj["name"];$u["descs"][]=null;}if(preg_match('~^CREATE( UNIQUE)? INDEX '.preg_quote(idf_escape($B).' ON '.idf_escape($S),'~').' \((.*)\)$~i',$ik[$B],$Zi)){preg_match_all('/("[^"]*+")+( DESC)?/',$Zi[2],$Xf);foreach($Xf[2]as$w=>$X){if($X)$u["descs"][$w]='1';}}if(!$K[""]||$u["type"]!="UNIQUE"||$u["columns"]!=$K[""]["columns"]||$u["descs"]!=$K[""]["descs"]||!preg_match("~^sqlite_~",$B))$K[$B]=$u;}return$K;}function
foreign_keys($S){$K=[];foreach(get_rows("PRAGMA foreign_key_list(".table($S).")")as$L){$n=&$K[$L["id"]];if(!$n)$n=$L;$n["source"][]=$L["from"];$n["target"][]=$L["to"];}return$K;}function
view($B){return["select"=>preg_replace('~^(?:[^`"[]+|`[^`]*`|"[^"]*")* AS\s+(?=\S)~iU','',get_val("SELECT sql FROM sqlite_master WHERE type = 'view' AND name = ".q($B)))];}function
collations(){return(isset($_GET["create"])?get_vals("PRAGMA collation_list",1):[]);}function
information_schema($h,$oj=""){return
false;}function
error(){return
h(connection()->error);}function
check_sqlite_name($B){$ud="db|sdb|sqlite";$Nl=(connection()->extension=="PDO_SQLite"&&PHP_VERSION_ID>=80100?"file:[^?#%\\0]+\\.($ud)(\\?[^\\0]*)?|":"");if(!preg_match("~^($Nl(?!file:)[^\\0]*\\.($ud))\\z~",$B)){connection()->error=lang(35,str_replace("|",", ",$ud));return
false;}return
true;}function
file_from_uri($B){return(preg_match('~^file:(//[^/]*)?(/(?=[a-zA-Z]:))?([^?]*)~',$B,$A)?$A[3]:$B);}function
create_database($h,$tb){if(file_exists(file_from_uri($h))){connection()->error=lang(36);return
false;}if(!check_sqlite_name($h))return
false;try{$z=new
Db();$z->attach(server_parts(["path"=>$h]),'','');}catch(\Exception$kd){connection()->error=$kd->getMessage();return
false;}$z->query('PRAGMA encoding = "UTF-8"');$z->query('CREATE TABLE adminer (i)');$z->query('DROP TABLE adminer');return
true;}function
drop_databases(array$g){connection()->attach(server_parts(["path"=>":memory:"]),'','');foreach($g
as$h){if(!check_sqlite_name($h))return
false;if(!@unlink(file_from_uri($h))){connection()->error=lang(36);return
false;}}return
true;}function
rename_database($B,$tb){if(!check_sqlite_name($B))return
false;connection()->attach(server_parts(["path"=>":memory:"]),'','');connection()->error=lang(36);return@rename(file_from_uri(DB),file_from_uri($B));}function
auto_increment(){return" PRIMARY KEY AUTOINCREMENT";}function
alter_table($S,$B,array$l,array$Od,$yb,$Zc,$tb,$Ha,$Yh){$Ql=($S==""||$Od||$Zc||$yb!==null);foreach($l
as$k){if($k[0]!=""||!$k[1]||$k[2]||$k[1][5]){$Ql=true;break;}}$ua=[];$Gh=[];foreach($l
as$k){if($k[1]){$ua[]=($Ql?$k[1]:"ADD ".implode($k[1]));if($k[0]!="")$Gh[$k[0]]=$k[1][0];}}if(!$Ql){foreach($ua
as$X){if(!queries("ALTER TABLE ".table($S)." $X"))return
false;}if($S!=$B&&!queries("ALTER TABLE ".table($S)." RENAME TO ".table($B)))return
false;}elseif(!recreate_table($S,$B,$ua,$Gh,$Od,$Ha,[],"","",$Zc,$yb))return
false;if($Ha){queries("BEGIN");queries("UPDATE sqlite_sequence SET seq = $Ha WHERE name = ".q($B));if(!connection()->affected_rows)queries("INSERT INTO sqlite_sequence (name, seq) VALUES (".q($B).", $Ha)");queries("COMMIT");}return
true;}function
recreate_table($S,$B,array$l,array$Gh,array$Od,$Ha="",$v=[],$Hc="",$ia="",$Zc="",$yb=null){if($S!=""){if(!$l){foreach(fields($S)as$w=>$k){if($v)$k["auto_increment"]=0;$l[]=process_field($k,$k);$Gh[$w]=idf_escape($w);}}$_i=false;foreach($l
as$k){if($k[6])$_i=true;}$Jc=[];foreach($v
as$w=>$X){if($X[2]=="DROP"){$Jc[$X[1]]=true;unset($v[$w]);}}foreach(indexes($S)as$vf=>$u){$e=[];foreach($u["columns"]as$w=>$d){if(!$Gh[$d])continue
2;$e[]=$Gh[$d].($u["descs"][$w]?" DESC":"");}if(!$Jc[$vf]){if($u["type"]!="PRIMARY"||!$_i)$v[]=[$u["type"],$vf,$e];}}foreach($v
as$w=>$X){if($X[0]=="PRIMARY"){unset($v[$w]);$Od[]="  PRIMARY KEY (".implode(", ",$X[2]).")";}elseif(preg_match('~^sqlite_autoindex_~',$X[1])){unset($v[$w]);$Od[]="  UNIQUE (".implode(", ",$X[2]).")";}}foreach(foreign_keys($S)as$vf=>$n){foreach($n["source"]as$w=>$d){if(!$Gh[$d])continue
2;$n["source"][$w]=idf_unescape($Gh[$d]);}if(!isset($Od[" $vf"]))$Od[]=" ".format_foreign_key($n);}queries("PRAGMA foreign_keys = 0");queries("PRAGMA legacy_alter_table = 1");queries("BEGIN");}$db=[];$_b=[];foreach($l
as$k){if(preg_match('~GENERATED~',$k[3]))unset($Gh[array_search($k[0],$Gh)]);if(preg_match("~^ COMMENT ('.*')$~s",$k[5],$A))$_b[count($db)]=idf_unescape($A[1]);unset($k[5]);$db[]="  ".implode($k);}$db=array_merge($db,array_values(array_filter($Od)));foreach(driver()->checkConstraints($S)as$w=>$hb){if($w!=$Hc)$db[]=" ".($w!=$hb?" CONSTRAINT ".idf_escape($w):"")." CHECK ($hb)";}if($ia)$db[]="  $ia";$Tk=($S!=""&&$S==$B?"adminer_$B":$B);if($S!=""&&(!$Zc||$yb===null)){$Q=table_status1($S);$Zc=$Zc?:idx($Q,"Engine");$yb=($yb===null?idx($Q,"Comment",""):$yb);}$Pf=function($Vk){return($Vk!=""?" -- ".preg_replace('~[\r\n]+~',' ',$Vk):"");};$Ob="CREATE TABLE ".table($Tk)." (".$Pf($yb)."\n";foreach($db
as$r=>$cb)$Ob
.=$cb.($r<count($db)-1?",":"").$Pf(idx($_b,$r))."\n";if(!queries("$Ob)".($Zc!="table"&&in_array($Zc,driver()->engines())?" $Zc":"")))return
false;if($S!=""){if($Gh&&!queries("INSERT INTO ".table($Tk)." (".implode(", ",$Gh).") SELECT ".implode(", ",array_map('Adminer\idf_escape',array_keys($Gh)))." FROM ".table($S)))return
false;$ul=[];foreach(triggers($S)as$sl=>$al){$ql=trigger($sl,$S);$ul[]="CREATE TRIGGER ".idf_escape($sl)." ".implode(" ",$al)." ON ".table($B)."\n$ql[Statement]";}$Ha=$Ha?"":get_val("SELECT seq FROM sqlite_sequence WHERE name = ".q($S));if(!queries("DROP TABLE ".table($S))||($S==$B&&!queries("ALTER TABLE ".table($Tk)." RENAME TO ".table($B)))||!alter_indexes($B,$v))return
false;if($Ha)queries("UPDATE sqlite_sequence SET seq = $Ha WHERE name = ".q($B));foreach($ul
as$ql){if(!queries($ql))return
false;}if(get_rows("PRAGMA foreign_key_check(".table($B).")")){connection()->error="FOREIGN KEY constraint failed";return
false;}queries("COMMIT");queries("PRAGMA foreign_keys = 1");queries("PRAGMA legacy_alter_table = 0");}return
true;}function
index_sql($S,$V,$B,$e){return"CREATE $V ".($V!="INDEX"?"INDEX ":"").idf_escape($B!=""?$B:uniqid($S."_"))." ON ".table($S)." $e";}function
alter_indexes($S,$ua){foreach($ua
as$zi){if($zi[0]=="PRIMARY")return
recreate_table($S,$S,[],[],[],"",$ua);}foreach(array_reverse($ua)as$X){if(!queries($X[2]=="DROP"?"DROP INDEX ".idf_escape($X[1]):index_sql($S,$X[0],$X[1],"(".implode(", ",$X[2]).")")))return
false;}return
true;}function
truncate_tables(array$U){return
apply_queries("DELETE FROM",$U);}function
drop_views(array$gm){return
apply_queries("DROP VIEW",$gm);}function
drop_tables(array$U){return
apply_queries("DROP TABLE",$U);}function
move_tables(array$U,array$gm,$Pk){return
false;}function
trigger($B,$S){if($B=="")return["Statement"=>"BEGIN\n\t;\nEND"];$t='(?:[^`"\s]+|`[^`]*`|"[^"]*")+';$tl=trigger_options();preg_match("~^CREATE\\s+TRIGGER\\s*$t\\s*(".implode("|",$tl["Timing"]).")\\s+([a-z]+)(?:\\s+OF\\s+($t))?\\s+ON\\s*$t\\s*(?:FOR\\s+EACH\\s+ROW\\s+)?(.*)~is",get_val("SELECT sql FROM sqlite_master WHERE type = 'trigger' AND name = ".q($B)),$A);if(!$A)return[];$ch=$A[3];return["Timing"=>strtoupper($A[1]),"Event"=>strtoupper($A[2]).($ch?" OF":""),"Of"=>idf_unescape($ch),"Trigger"=>$B,"Statement"=>$A[4],];}function
triggers($S){$K=[];$tl=trigger_options();foreach(get_rows("SELECT * FROM sqlite_master WHERE type = 'trigger' AND tbl_name = ".q($S))as$L){preg_match('~^CREATE\s+TRIGGER\s*(?:[^`"\s]+|`[^`]*`|"[^"]*")+\s*('.implode("|",$tl["Timing"]).')\s*(.*?)\s+ON\b~i',$L["sql"],$A);$K[$L["name"]]=[$A[1],$A[2]];}return$K;}function
trigger_options(){return["Timing"=>["BEFORE","AFTER","INSTEAD OF"],"Event"=>["INSERT","UPDATE","UPDATE OF","DELETE"],"Type"=>["FOR EACH ROW"],];}function
last_id($J){return
get_val("SELECT LAST_INSERT_ROWID()");}function
explain(Db$Db,$I){return$Db->query("EXPLAIN QUERY PLAN $I");}function
found_rows(array$T,array$Z){}function
types($ud=false){return[];}function
create_sql($S,$Ha,$rk){$K=get_val("SELECT sql FROM sqlite_master WHERE type IN ('table', 'view') AND name = ".q($S));foreach(indexes($S)as$B=>$u){if($B==''||$u['type']=='FULLTEXT')continue;$K
.=";\n\n".index_sql($S,$u['type'],$B,"(".implode(", ",array_map('Adminer\idf_escape',$u['columns'])).")");}return$K;}function
truncate_sql($S){return"DELETE FROM ".table($S);}function
use_sql($ac,$rk=""){return"";}function
trigger_sql($S){return
implode(get_vals("SELECT sql || ';;\n' FROM sqlite_master WHERE type = 'trigger' AND tbl_name = ".q($S)));}function
show_variables(){$K=[];foreach(get_rows("PRAGMA pragma_list")as$L){$B=$L["name"];if($B!="pragma_list"&&$B!="compile_options"){$K[$B]=[$B,''];foreach(get_rows("PRAGMA $B")as$L)$K[$B][1].=implode(", ",$L)."\n";}}return$K;}function
show_status(){$K=[];foreach(get_vals("PRAGMA compile_options")as$sh)$K[]=explode("=",$sh,2)+['',''];return$K;}function
convert_field(array$k){}function
unconvert_field(array$k,$K){return$K;}function
support($yd){return
preg_match('~^(check|columns|comment|database|drop_col|dump|fast_status|indexes|descidx|move_col|sql|status|table|transaction_ddl|trigger|variables|view|view_trigger)$~',$yd);}class
Adminer{static$instance;var$error='';function
name(){return"<a href='https://www.adminer.org/'".target_blank()." id='h1'><img src='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.2+af751dcd")."' width='24' height='24' alt='' id='logo'>Adminer</a>";}function
credentials(){return[SERVER,$_GET["username"],get_password()];}function
connectSsl(){}function
permanentLogin($Ob=false){return
password_file($Ob);}function
bruteForceKey(){return$_SERVER["REMOTE_ADDR"];}function
verifyLoginToken(){return
true;}function
serverName($O){return
h($O);}function
database(){return
DB;}function
databases($Md=true){return
get_databases($Md);}function
pluginsLinks(){}function
operators($Ak=null){return
driver()->operators($Ak);}function
schemas(){$K=schemas();if($_GET["ns"]!=""&&!in_array($_GET["ns"],$K))array_unshift($K,$_GET["ns"]);return$K;}function
queryTimeout(){return
2;}function
afterConnect(){}function
headers(){}function
csp(array$Rb){return$Rb;}function
verifyVersion(){return
true;}function
donation(){return"<a href='https://www.adminer.org/donation/'".target_blank()." id='donation' title='".lang(37)."'>❤️</a>";}function
serviceWorker(){service_worker();}function
manifest(){$De=$_SERVER["HTTP_HOST"]?:$_SERVER["SERVER_NAME"];$Cj=preg_replace('~\?.*~','',ME)?:'.';return['name'=>"Adminer".($De!=""?" - $De":""),'short_name'=>'Adminer','description'=>lang(38),'start_url'=>$Cj,'scope'=>$Cj,'display'=>'minimal-ui','icons'=>[['src'=>preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.2+af751dcd",'sizes'=>'any','type'=>'image/svg+xml']],];}function
head($Wb=null){return
true;}function
bodyClass(){echo" adminer";}function
css(){$K=[];foreach(["","-dark"]as$Bg){$m="adminer$Bg.css";if(file_exists($m)){$Dd=file_get_contents($m);$K["$m?v=".crc32($Dd)]=($Bg?"dark":(preg_match('~prefers-color-scheme:\s*dark~',$Dd)?'':'light'));}}return$K;}function
loginForm(){echo"<table class='layout'>\n",adminer()->loginFormField('driver','<tr><th>'.lang(39).'<td>',input_hidden("auth[driver]","sqlite")."SQLite"),input_hidden("auth[server]",SERVER),adminer()->loginFormField('username','<tr><th>'.lang(40).'<td>','<input name="auth[username]" id="username" autofocus value="'.h($_GET["username"]).'" autocomplete="username" autocapitalize="off">'),adminer()->loginFormField('password','<tr><th>'.lang(41).'<td>','<input type="password" name="auth[password]" autocomplete="current-password">'),adminer()->loginFormField('db','<tr><th>'.lang(17).'<td>','<input name="auth[db]" value="'.h($_GET["db"]).'" autocapitalize="off">'),"</table>\n","<p><input type='submit' value='".lang(42)."'>\n",checkbox("auth[permanent]",1,$_COOKIE["adminer_permanent"],lang(43))."\n";}function
loginFormField($B,$ve,$Y){return$ve.$Y."\n";}function
login($Uf,$F){if($F=="")return
lang(44).require_password_link(null);if(!Driver::$passwords)return
lang(45).require_password_link($F);if(!password_required())return
lang(46).require_password_link($F);return
true;}function
tableName(array$Ak){return
h($Ak["Name"]);}function
fieldName(array$k,$D=0){$V=$k["full_type"].($k["null"]?" NULL":"");$yb=$k["comment"];return'<span title="'.h($V.($yb!=""?($V?": ":"").$yb:'')).'">'.h($k["field"]).'</span>';}function
commentValue($V,$yb){if($yb==""||$V=='SCHEMA'||$V=='TABLE'||$V=='COLUMN')return
h($yb);$ui=function($nj,$ab='td'){return
preg_replace('~^~m','<tr>',preg_replace('~\|~',"<$ab>",preg_replace('~\|$~m',"",rtrim($nj))));};$S='(\+--[-+]+\+\n)';$L='(\| .* \|\n)';return"<pre>\n".preg_replace_callback("~^$S?$L$S?($L*)$S?~m",function($A)use($ui){return"<table>\n".($A[1]?"<thead>".$ui($A[2],'th')."<tbody>\n":$ui($A[2])).$ui($A[4])."\n</table>";},preg_replace('~(\n(    -|mysql)&gt; )(.+)~',"\\1<code class='jush-sql'>\\3</code>",preg_replace('~(.+)\n---+\n~',"<b>\\1</b>\n",h($yb))))."</pre>\n";}function
commentInput($V,$b,$yb){$Y=h($yb);return(preg_match('~\n~',$Y)?"<textarea$b rows='2' cols='".($V=='TABLE'?20:30)."' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$b value='$Y'>");}function
selectLinks(array$Ak,$P=""){$B=$Ak["Name"];echo'<p class="links">';$Qf=[];if($B!="")$Qf["select"]=lang(47);if(support("table")||support("indexes"))$Qf["table"]=lang(48);if(support("table")){if(is_view($Ak)){if(support("view"))$Qf["view"]=lang(49);}elseif(function_exists('Adminer\alter_table')&&$B!="")$Qf["create"]=lang(50);}if($P!==null)$Qf["edit"]=lang(51);foreach($Qf
as$w=>$X)echo" <a href='".h(ME)."$w=".url_escape($B).($w=="edit"?$P:"")."'".bold(isset($_GET[$w])).">$X</a>";echo"\n";}function
foreignKeys($S){return
foreign_keys($S);}function
backwardKeys($S,$_k){return[];}function
backwardKeysPrint(array$Ma,array$L){}function
selectQuery($I,$jk,$wd=false){$K="\n";if(!$wd&&($jm=driver()->warnings())){$s="warnings";$K=", <a href='#$s' class='toggle'>".lang(52)."</a>"."$K<div id='$s' class='hidden'>\n$jm</div>\n";}return"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$I))."</code> <span class='time'>(".format_time($jk).")</span>".(support("sql")?" <a href='".h(ME)."sql=".url_escape($I)."' class='hover'>".lang(20)."</a>":"").$K;}function
sqlCommandQuery($I){return
shorten_utf8(trim($I),1000);}function
sqlPrintAfter(){}function
sqlUrlLength(){return
2000;}function
explain(Db$Db,$I,array$_h){$J=explain($Db,$I);if(!$J)return"";ob_start();print_select_result($J,$Db,$_h);return
ob_get_clean();}function
rowDescription($S){return"";}function
rowDescriptions(array$M,array$Pd){return$M;}function
selectLink($X,array$k){}function
selectVal($X,$z,array$k,$Fh){$K=($X===null?"<i>NULL</i>":(preg_match("~char|binary|boolean~",$k["type"])&&!preg_match("~var~",$k["type"])?"<code>$X</code>":(preg_match('~^jsonb?$~',$k["full_type"])?"<code class='jush-json'>$X</code>":$X)));if(is_blob($k)&&!is_utf8($X))$K="<i>".lang(53,strlen($Fh))."</i>";return($z?"<a href='".h($z)."'".(is_url($z)?target_blank():"").">$K</a>":$K);}function
editVal($X,array$k){return$X;}function
config(){return[];}function
tableStructurePrint(array$l,$Ak=null){echo"<div class='scrollable'>\n","<table class='nowrap odds'>\n","<thead><tr><th>".lang(54)."<th>".lang(55).(support("comment")?"<th>".lang(56):"")."<tbody>\n";$Ul=(support("type")?types():[]);foreach($l
as$k){echo"<tr><th>".h($k["field"]).doc_link([JUSH=>$k["doc"]]);$V=h($k["full_type"]);$tb=h($k["collation"]);echo"<td><span title='$tb'>".(in_array($V,$Ul)?"<a href='".h(ME.'type='.url_escape($V))."'>$V</a>":$V.($tb&&isset($Ak["Collation"])&&$tb!=$Ak["Collation"]?" $tb":""))."</span>",($k["null"]?" <i>NULL</i>":""),($k["auto_increment"]?" <i>".lang(57)."</i>":""),(isset($k["default"])?" <span title='".lang(58)."'>[<b>".($k["generated"]||$k["default_sql"]?"<code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($k["default"])),80,"</code>"):h($k["default"]))."</b>]</span>":""),(support("comment")?"<td>".adminer()->commentValue('COLUMN',$k["comment"]):""),"\n";}echo"</table>\n","</div>\n";}function
tableIndexesPrint(array$v,array$Ak){$Th=false;foreach($v
as$B=>$u)$Th|=!!$u["partial"];echo"<table>\n";$gc=first(driver()->indexAlgorithms($Ak));foreach($v
as$B=>$u){ksort($u["columns"]);$Ai=[];foreach($u["columns"]as$w=>$X)$Ai[]="<i>".h($X)."</i>".($u["lengths"][$w]?"(".h($u["lengths"][$w]).")":"").($u["descs"][$w]?" DESC":"");echo"<tr title='".h($B)."'>","<th>".h($u["type"]).($gc&&$u['algorithm']!=$gc?" (".h($u['algorithm']).")":""),"<td>".implode(", ",$Ai).($u["invalid"]?" <span class='error'>INVALID</span>":"");if($Th)echo"<td>".($u['partial']?"<code class='sql jush-".JUSH."'>WHERE ".h($u['partial']):"");echo"\n";}echo"</table>\n";}function
namePattern($V){if($V=="FOREIGN"||$V=="CHECK")return"";if($V=="TRIGGER")return"{table}_{timing}{event}";return(JUSH=="sql"?"":"{table}_")."{columns}";}function
selectColumnInput($b,array$e,$Y="",$ki=""){return
select_input($b,$e,$Y,$ki);}function
selectColumnsPrint(array$N,array$e){print_fieldset("select",lang(59),$N);$r=0;$N[""]=[];foreach($N
as$w=>$X){$X=idx($_GET["columns"],$w,[]);$d=adminer()->selectColumnInput(" name='columns[$r][col]' data-default=''".on('change',($w!==""?'selectFieldChange':'selectAddRow')),$e,$X["col"]);echo"<div>".(driver()->functions||driver()->grouping?html_select("columns[$r][fun]",[-1=>""]+array_filter([lang(60)=>driver()->functions,lang(61)=>driver()->grouping]),$X["fun"]," data-default=''".on('change',($w!==""?'helpClose':'selectFunAddRow')).on_help_value(' (.*)|$','($1)'))."($d)":$d)."</div>\n";$r++;}echo"</div></fieldset>\n";}function
selectSearchPrint(array$Z,array$e,array$v,$Ak=null){print_fieldset("search",lang(18),$Z);foreach($v
as$r=>$u){if($u["type"]=="FULLTEXT")echo"<div>(<i>".implode("</i>, <i>",array_map('Adminer\h',$u["columns"]))."</i>) ".h(driver()->fulltextOperator)," <input type='search' name='fulltext[".h($r)."]' value='".h(idx($_GET["fulltext"],$r))."' data-default=''".on('input','selectFieldChange').">",(JUSH=='sql'?checkbox("boolean[$r]",1,isset($_GET["boolean"][$r]),"BOOL"):''),"</div>\n";}$qh=adminer()->operators($Ak);foreach(array_merge((array)$_GET["where"],[[]])as$r=>$X){$r=number($r);if(!$X||(("$X[col]$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$qh)))echo"<div>".adminer()->selectColumnInput(" name='where[$r][col]' data-default=''".on('change',($X?'selectFieldChange':'selectAddRow')),$e,$X["col"],"(".lang(62).")"),html_select("where[$r][op]",$qh,$X["op"]," data-default='".h(first($qh))."'".on('change','selectFirstChange')),"<input type='search' name='where[$r][val]' value='".h($X["val"])."' data-default=''".on('input','selectFirstChange').on('keydown','selectSearchKeydown').on('search','selectSearchSearch').">","</div>\n";}echo"</div></fieldset>\n";}function
selectOrderPrint(array$D,array$e,array$v){print_fieldset("sort",lang(63),$D);$r=0;foreach((array)$_GET["order"]as$w=>$X){if($X!=""){echo"<div>".adminer()->selectColumnInput(" name='order[$r]' data-default=''".on('change','selectFieldChange'),$e,$X),checkbox("desc[$r]",1,isset($_GET["desc"][$w]),lang(64))."</div>\n";$r++;}}echo"<div>".adminer()->selectColumnInput(" name='order[$r]' data-default=''".on('change','selectAddRow'),$e),checkbox("desc[$r]",1,false,lang(64))."</div>\n","</div></fieldset>\n";}function
selectLimitPrint($y){echo"<fieldset><legend>".lang(65)."</legend><div>","<input type='number' name='limit' class='size' value='".h($y?:"")."' data-default='50'".on('input','selectFieldChange').">","</div></fieldset>\n";}function
selectLengthPrint($Wk){echo"<fieldset><legend>".lang(66)."</legend><div>","<input type='number' name='text_length' class='size' value='".h($Wk)."' data-default='100'>","</div></fieldset>\n";}function
selectActionPrint(array$v){echo"<fieldset><legend>".lang(67)."</legend><div>","<input type='submit' value='".lang(59)."'>"," <span id='noindex' title='".lang(68)."'></span>","<script".nonce().">\n","const indexColumns = ";$e=[];foreach($v
as$u){$Vb=reset($u["columns"]);if($u["type"]!="FULLTEXT"&&$Vb)$e[$Vb]=1;}$e[""]=1;foreach($e
as$w=>$X)json_row($w);echo";\n","selectFieldChange.call(qs('#form')['select']);\n","</script>\n","</div></fieldset>\n";}function
selectCommandPrint(){return!information_schema(DB);}function
selectImportPrint(){return!information_schema(DB);}function
selectEmailPrint(array$Uc,array$e){}function
selectColumnsProcess(array$e,array$v){$N=[];$q=[];foreach((array)$_GET["columns"]as$w=>$X){if($X["fun"]=="count"||($X["col"]!=""&&(!$X["fun"]||in_array($X["fun"],driver()->functions)||in_array($X["fun"],driver()->grouping)))){$N[$w]=apply_sql_function($X["fun"],($X["col"]!=""?idf_escape($X["col"]):"*"));if(!in_array($X["fun"],driver()->grouping))$q[]=$N[$w];}}return[$N,$q];}function
selectSearchProcess(array$l,array$v,$Ak=null){$K=[];foreach($v
as$r=>$u){if($u["type"]=="FULLTEXT"&&idx($_GET["fulltext"],$r)!="")$K[]=driver()->fulltextSql($r,$u,$_GET["fulltext"][$r],isset($_GET["boolean"][$r]));}$qh=adminer()->operators($Ak);foreach((array)$_GET["where"]as$w=>$X){$X+=["col"=>"","op"=>first($qh),"val"=>""];$_GET["where"][$w]=$X;$c=$X["col"];if(("$c$X[val]"!=""||preg_match('~NULL$~',$X["op"]))&&in_array($X["op"],$qh)){if($X["op"]=="SQL"&&(!$_POST||!verify_token()))SqlDb::$untrusted=true;$Bb=[];foreach(($c!=""?[$c=>idx($l,$c,[])]:$l)as$B=>$k){if($c!=""||is_searchable($k,$X))$Bb[]=adminer()->selectSearchCondition(driver()->convertSearch(idf_escape($B),$X,$k),$X["op"],$X["val"]);}$K[]=(count($Bb)==1?$Bb[0]:($Bb?"(".implode(" OR ",$Bb).")":"1 = 0"));}}return$K;}function
selectSearchCondition($d,$mh,$X){if(preg_match('~IN$~',$mh))return"$d $mh ".($X!=""?process_in($X):"(NULL)");if($mh=="BETWEEN")return"$d $mh ".process_between($X);if($mh=="SQL")return"$d $X";if(preg_match('~^(I?LIKE) %%$~',$mh,$A))return"$d $A[1] ".q("%$X%");if($mh=="FIND_IN_SET")return"$mh(".q($X).", $d)";return"$d $mh".(!preg_match('~NULL$~',$mh)?" ".q($X):"");}function
selectOrderProcess(array$l,array$v){$K=[];foreach((array)$_GET["order"]as$w=>$X){if($X!="")$K[]=(preg_match('~^((COUNT\(DISTINCT |[A-Z0-9_]+\()(`(?:[^`\\\\]|``)+`|"(?:[^"\\\\]|"")+")\)|COUNT\(\*\))$~',$X)?$X:idf_escape($X)).(isset($_GET["desc"][$w])?" DESC".(JUSH=='pgsql'&&idx($l[$X],"null")?" NULLS LAST":""):"");}return$K;}function
selectLimitProcess(){return(isset($_GET["limit"])?intval($_GET["limit"]):50);}function
selectLengthProcess(){return(isset($_GET["text_length"])?"$_GET[text_length]":"100");}function
selectEmailProcess(array$Z,array$Pd){return
false;}function
selectQueryBuild(array$N,array$Z,array$q,array$D,$y,$E){return"";}function
executeQuery($I,$Za){return$Za();}function
messageQuery($I,$Yk,$wd=false){restart_session();$Ae=&get_session("queries");if(!idx($Ae,$_GET["db"]))$Ae[$_GET["db"]]=[];if(strlen($I)>1e6)$I=preg_replace('~[\x80-\xFF]+$~','',substr($I,0,1e6))."\n…";$Ae[$_GET["db"]][]=[$I,time(),$Yk];$ek="sql-".count($Ae[$_GET["db"]]);$K="<a href='#$ek' class='toggle'>".lang(69)."</a> ".copy_icon()."\n";if(!$wd&&($jm=driver()->warnings())){$s="warnings-".count($Ae[$_GET["db"]]);$K="<a href='#$s' class='toggle'>".lang(52)."</a>, $K<div id='$s' class='hidden'>\n$jm</div>\n";}return" <span class='time'>".@date("H:i:s")."</span>"." $K<div id='$ek' class='hidden'><pre><code class='jush-".JUSH."'".(utf8_length($I)>1e4?" data-full='".h($I)."'":"").">".shorten_utf8($I,1e4)."</code></pre>".($Yk?" <span class='time'>($Yk)</span>":'').(support("sql")?'<p><a href="'.h(str_replace("db=".url_escape(DB),"db=".url_escape($_GET["db"]),ME).'sql=&history='.(count($Ae[$_GET["db"]])-1)).'">'.lang(20).'</a>':'').'</div>';}function
error(){return
error();}function
editRowPrint($S,array$l,$L,$Jl,$I='',$Yk=''){echo($I!=""?"<p><code class='sql jush-".JUSH."'>".h(str_replace("\n"," ",$I))."</code> <span class='time'>($Yk)</span>\n":"");}function
editFunctions(array$k){$K=($k["null"]?"NULL/":"");$re=isset($_GET["select"])||where($_GET);foreach([driver()->insertFunctions,driver()->editFunctions]as$w=>$be){if(!$w||(!isset($_GET["call"])&&$re)){foreach($be
as$gi=>$X){if(!$gi||preg_match("~$gi~",$k["type"]))$K
.="/$X";}}if($w&&$be&&!preg_match('~set|bool~',$k["type"])&&!is_blob($k))$K
.="/SQL";}if($k["auto_increment"]&&!$re)$K=lang(57);return
explode("/",$K);}function
editInput($S,array$k,$b,$Y){if($k["type"]=="enum")return(isset($_GET["select"])?"<label><input type='radio'$b value='orig' checked><i>".lang(12)."</i></label> ":"").enum_input("radio",$b,$k,$Y,"NULL");return"";}function
editHint($S,array$k,$Y){return"";}function
processInput(array$k,$Y,$p=""){if($p=="SQL")return$Y;$B=$k["field"];$K=q($Y);if(preg_match('~^(now|getdate|uuid)$~',$p))$K="$p()";elseif(preg_match('~^current_(date|timestamp)$~',$p))$K=$p;elseif(preg_match('~^([+-]|\|\|)$~',$p))$K=idf_escape($B)." $p $K";elseif(preg_match('~^[+-] interval$~',$p))$K=idf_escape($B)." $p ".(preg_match("~^(\\d+|'[0-9.: -]') [A-Z_]+\$~i",$Y)&&JUSH!="pgsql"?$Y:$K);elseif(preg_match('~^(addtime|subtime|concat)$~',$p))$K="$p(".idf_escape($B).", $K)";elseif(preg_match('~^(md5|sha1|password|encrypt)$~',$p))$K="$p($K)";return
unconvert_field($k,$K);}function
dumpOutput(){$K=['text'=>lang(70),'file'=>lang(71)];if(function_exists('gzencode'))$K['gz']='gzip';return$K;}function
dumpFormat(){return(support("dump")?['sql'=>'SQL']:[])+['csv'=>'CSV,','csv;'=>'CSV;','tsv'=>'TSV'];}function
dumpPrint(){}function
dumpDatabase($h){}function
dumpTable($S,$rk,$nf=0){if($_POST["format"]!="sql"){echo"\xef\xbb\xbf";if($rk)dump_csv(array_keys(fields($S)));}else{if($nf==2){$l=[];foreach(fields($S)as$B=>$k)$l[]=idf_escape($B)." ".full_type_sql($k);$Ob="CREATE TABLE ".table($S)." (".implode(", ",$l).")";}else$Ob=create_sql($S,$_POST["auto_increment"],$rk);set_utf8mb4($Ob);if($rk&&$Ob){if(($rk=="DROP+CREATE"&&!function_exists('Adminer\drop_sql'))||$nf==1)echo"DROP ".($nf==2?"VIEW":"TABLE")." IF EXISTS ".table($S).";\n";if($nf==1)$Ob=remove_definer($Ob);echo"$Ob;\n\n";}}}function
dumpData($S,$rk,$I,array$N=[],array$Z=[],array$q=[],array$D=[]){if($rk){$dg=(JUSH=="sqlite"?0:1048576);$l=[];$Ie=false;if($_POST["format"]=="sql"){if($rk=="TRUNCATE+INSERT"&&!function_exists('Adminer\truncate_all_sql'))echo
truncate_sql($S).";\n";$l=fields($S);if(JUSH=="mssql"){foreach($l
as$k){if($k["auto_increment"]){echo"SET IDENTITY_INSERT ".table($S)." ON;\n";$Ie=true;break;}}}}$J=($I!=""?connection()->query($I,1):driver()->select($S,($N?:["*"]),$Z,$q,$D,0));if($J){$af="";$Xa="";$wf=[];$ce=[];$Kh="";$tk="";$_d=($S!=''?'fetch_assoc':'fetch_row');$Nb=0;while($L=$J->$_d()){if(!$wf){$bm=[];foreach($L
as$X){$k=$J->fetch_field();if(idx($l[$k->name],'generated')){$ce[$k->name]=true;continue;}$wf[]=$k->name;if(JUSH=="pgsql"&&isset($l[$k->name])&&is_identity_always($l[$k->name]))$Kh=" OVERRIDING SYSTEM VALUE";$w=idf_escape($k->name);$bm[]="$w = VALUES($w)";}$tk=($rk=="INSERT+UPDATE"?"\nON DUPLICATE KEY UPDATE ".implode(", ",$bm):"").";\n";}foreach($L
as$w=>$X){if(is_array($X))$L[$w]=json_encode($X,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);}if($_POST["format"]!="sql"){if($rk=="table"){dump_csv($wf);$rk="INSERT";}dump_csv($L);}else{if(!$af)$af="INSERT INTO ".table($S)." (".implode(", ",array_map('Adminer\idf_escape',$wf)).")$Kh VALUES";foreach($L
as$w=>$X){if($ce[$w]){unset($L[$w]);continue;}$k=$l[$w];$L[$w]=($X===null?"NULL":($X===false?0:unconvert_field($k,preg_match(number_type(),$k["type"])&&!preg_match('~\[~',$k["full_type"])&&is_numeric($X)?$X:(!is_blob($k)||is_utf8($X)?q($X):driver()->quoteBinary($X)))));}$nj=($dg?"\n":" ")."(".implode(",\t",$L).")";if(!$Xa)$Xa=$af.$nj;elseif(JUSH=='mssql'?$Nb%1000!=0:strlen($Xa)+4+strlen($nj)+strlen($tk)<$dg)$Xa
.=",$nj";else{echo$Xa.$tk;$Xa=$af.$nj;}}$Nb++;}if($Xa)echo$Xa.$tk;}elseif($_POST["format"]=="sql")echo"-- ".str_replace("\n"," ",connection()->error)."\n";else
dump_csv([connection()->error]);if($Ie)echo"SET IDENTITY_INSERT ".table($S)." OFF;\n";}}function
dumpFilename($He){return
friendly_url($He!=""?$He:(SERVER?:"localhost"));}function
dumpHeaders($He,$Hg=false){$Jh=$_POST["output"];$sd=(preg_match('~sql~',$_POST["format"])?"sql":($Hg?"tar":"csv"));header("Content-Type: ".($Jh=="gz"?"application/x-gzip":($sd=="tar"?"application/x-tar":($sd=="sql"||$Jh!="file"?"text/plain":"text/csv")."; charset=utf-8")));if($Jh=="gz"){ob_start(function($R){return
gzencode($R);},1e6);}return$sd;}function
dumpFooter(){if($_POST["format"]=="sql")echo"-- ".gmdate("Y-m-d H:i:s e")."\n";}function
importServerPath(){return"adminer.sql";}function
importPrint(){}function
importProcess(){return
false;}function
homepage(){echo'<p class="links">'.($_GET["ns"]==""&&support("database")?'<a href="'.h(ME).'database=">'.lang(72)."</a>\n":""),(support("scheme")?"<a href='".h(ME)."scheme='>".($_GET["ns"]!=""?lang(73):lang(74))."</a>\n":""),($_GET["ns"]!==""?'<a href="'.h(ME).'schema=">'.lang(75)."</a>\n":""),(support("privileges")?"<a href='".h(ME)."privileges='>".lang(76)."</a>\n":"");if($_GET["ns"]!=="")echo(support("routine")?"<a href='#routines'>".lang(77)."</a>\n":""),(support("sequence")?"<a href='#sequences'>".lang(78)."</a>\n":""),(support("type")?"<a href='#user-types'>".lang(0)."</a>\n":""),(support("event")?"<a href='#events'>".lang(79)."</a>\n":"");return
true;}function
navigation($Ag){echo"<h1>".adminer()->name()." <span class='version'>".VERSION;$Tg=$_COOKIE["adminer_version"];echo" <a href='https://www.adminer.org/#download'".target_blank()." id='version'>".(version_compare(VERSION,$Tg)<0?h($Tg):"").version_iframe()."</a>","</span></h1>\n";switch_lang();if($Ag=="auth"){$Jh="";foreach((array)$_SESSION["pwds"]as$dm=>$Mj){foreach($Mj
as$O=>$Wl){$B=h(get_setting("vendor-$dm-$O")?:get_driver($dm));foreach($Wl
as$Vl=>$F){if($B&&$F!==null){$ec=$_SESSION["db"][$dm][$O][$Vl];foreach(($ec?array_keys($ec):[""])as$h)$Jh
.="<li><a href='".h(auth_url($dm,$O,$Vl,$h))."'>($B) ".h("$Vl@").($O!=""?adminer()->serverName($O):"").h($h!=""?" - $h":"")."</a>\n";}}}}if($Jh)echo"<ul id='logins'".on('mouseover','menuOver').on('mouseout','menuOut').">\n$Jh</ul>\n";}else{$U=[];if($_POST&&!$Ag&&DB!="")connection()->select_db(DB);if($_GET["ns"]!==""&&!$Ag&&DB!="")$U=table_status('',true);adminer()->syntaxHighlighting($U);adminer()->databasesPrint($Ag);$ga=[];if(DB==""||!$Ag){if(support("sql")){$ga['sql']="<a href='".h(ME)."sql='".bold(isset($_GET["sql"])&&!isset($_GET["import"])).">".lang(69)."</a>";$ga['import']="<a href='".h(ME)."import='".bold(isset($_GET["import"])).">".lang(80)."</a>";}$ga['dump']="<a href='".h(ME)."dump=".url_escape(isset($_GET["table"])?$_GET["table"]:$_GET["select"])."' id='dump'".bold(isset($_GET["dump"])).">".lang(81)."</a>";}$Ne=$_GET["ns"]!==""&&!$Ag&&DB!="";if($Ne&&function_exists('Adminer\alter_table'))$ga['create']='<a href="'.h(ME).'create="'.bold($_GET["create"]==="").">".lang(82)."</a>";$ga=adminer()->menuActions($ga,$Ag);echo($ga?"<p class='links'>\n".implode("\n",$ga)."\n":"");$yj=[];if($Ne){if(function_exists('Adminer\alter_table'))$yj[]=[lang(82),ME."create="];if(support("view"))$yj[]=[lang(83),ME."view="];$yj[]=[lang(75),ME."schema="];$zd=['routine'=>['routines',lang(77)],'sequence'=>['sequences',lang(78)],'type'=>['user-types',lang(0)],'event'=>['events',lang(79)],];foreach($zd
as$yd=>$xj){if(support($yd))$yj[]=[$xj[1],substr(ME,0,-1)."#$xj[0]"];}}if(DB!=""&&!$Ag&&support("extension"))$yj[]=[lang(84),preg_replace('~&ns=[^&]*~','',ME)."ns=#extensions"];$Lj=['privileges'=>lang(76),'processlist'=>lang(85),'variables'=>lang(86),'status'=>lang(87),];foreach($Lj
as$w=>$X){if(support($w))$yj[]=[$X,preg_replace('~&(db|ns)=[^&]*~','',ME)."$w="];}echo($yj?script("jumpSections.unshift(...".json_encode($yj,JSON_UNESCAPED_UNICODE).");"):"");if($Ne){if($U)adminer()->tablesPrint($U);else
echo"<p class='message'>".lang(19)."</p>\n";}}}function
syntaxHighlighting(array$U){echo
script_src(preg_replace("~\\?.*~","",ME)."?file=jush.js&version=6.3.2+af751dcd",true);$Dg=preg_replace('~<(?=/script)~i','<\\',Driver::jushModule());echo($Dg?script("addEventListener('DOMContentLoaded', () => {\n$Dg\n});"):"");if(support("sql")){echo"<script".nonce().">\n";if($U){$Qf=[];foreach($U
as$S=>$V)$Qf[]=js_escape_re($S);echo"var jushLinks = { ".JUSH.":";json_row(js_escape(ME).(support("table")?"table":"select").'=$&','/\b(?<!\$)('.implode('|',$Qf).')(?!\$)\b/g',false);$fk=["sql","check","event","procedure","trigger","view","type","table","processlist"];json_row('');echo"};\n";foreach(["bac","bra","sqlite_quo","mssql_bra"]as$X)echo"jushLinks.$X = jushLinks.".JUSH.";\n";if(array_intersect_key($_GET,array_flip(["sql","check","event","procedure","trigger","view"]))){$mk=(isset($_GET["trigger"])?['INSERT INTO','UPDATE','DELETE FROM']:(isset($_GET["check"])?[]:(isset($_GET["view"])?['SELECT']:null)));$Ia=Driver::jushAutocomplete($U,$mk);echo($Ia?"addEventListener('DOMContentLoaded', () => { autocompleter = $Ia; });\n":"");}}echo"</script>\n";}echo
script("syntaxHighlighting('".doc_version()."', '".connection()->flavor."');");}function
databasesPrint($Ag){if(support("single_db"))return;$g=adminer()->databases();if(DB&&$g&&!in_array(DB,$g))array_unshift($g,DB);echo"<form>\n<p id='dbs'>\n";hidden_fields_get();$bc=on('mousedown','dbMouseDown').on('change','dbChange');echo"<label title='".lang(17)."'>".lang(88).": ".($g?html_select("db",[""=>""]+group_system($g),DB,$bc):"<input name='db' value='".h(DB)."' autocapitalize='off' size='19'>\n")."</label>","<input type='submit' value='".lang(31)."'".($g?" class='hidden'":"").">\n";foreach(["import","sql","schema","dump","privileges"]as$X){if(isset($_GET[$X])){echo
input_hidden($X);break;}}echo"</p></form>\n";}function
menuActions(array$ga,$Ag){return$ga;}function
tablesPrint(array$U){echo"<ul id='tables'".on('mouseover','menuOver').on('mouseout','menuOut').">";foreach($U
as$S=>$Q){$S="$S";$B=adminer()->tableName($Q);if($B!=""&&!$Q["dependent"])echo'<li><a href="'.h(ME).'select='.url_escape($S).'"'.bold($_GET["select"]==$S||$_GET["edit"]==$S,"select hover")." title='".lang(47)."'>".lang(13)."</a> ",(support("table")||support("indexes")?'<a href="'.h(ME).'table='.url_escape($S).'"'.bold(in_array($S,[$_GET["table"],$_GET["create"],$_GET["indexes"],$_GET["foreign"],$_GET["trigger"],$_GET["check"],$_GET["view"]]),(is_view($Q)?"view":"structure"))." title='".lang(48)."'>$B</a>":"<span>$B</span>")."\n";}echo"</ul>\n";}function
showVariables(){return
show_variables();}function
showStatus(){return
show_status();}function
processList(){return
process_list();}function
killProcess($s){return
kill_process($s);}function
formatSizeValue($X){return
format_number($X);}}class
Plugins{private
static$append=['dumpFormat'=>true,'dumpOutput'=>true,'editRowPrint'=>true,'editFunctions'=>true,'config'=>true];var$plugins;var$disabled=[];var$drivers=[];var$driverFiles=[];var$error='';private$hooks=[];function
__construct($oi){$Fc=SqlDriver::$drivers;$xe=" href='https://www.adminer.org/plugins/#use'".target_blank();if($oi===null){$oi=[];$Qa="adminer-plugins";if(is_dir($Qa)){foreach(glob("$Qa/*.php")as$m){$Ed=SqlDriver::$drivers;$this->includeOnce($m);foreach(array_diff_key(SqlDriver::$drivers,$Ed)as$s=>$B)$this->driverFiles[$s]=$m;}}if(file_exists("$Qa.php")){$Pe=$this->includeOnce("$Qa.php");if(is_array($Pe)){foreach($Pe
as$w=>$li)$oi[is_object($li)?get_class($li):$w]=$li;}else$this->error
.=lang(89,"<b>$Qa.php</b>",$xe)."<br>";}foreach(get_declared_classes()as$pb){if(!$oi[$pb]&&(preg_match('~^Adminer\w~i',$pb)||is_subclass_of($pb,'Adminer\Plugin'))){$Vi=new
\ReflectionClass($pb);$Fb=$Vi->getConstructor();if($Fb&&$Fb->getNumberOfRequiredParameters())$this->error
.=lang(90,$xe,"<b>$pb</b>","<b>$Qa.php</b>")."<br>";else$oi[$pb]=new$pb;}}}$ef=array_filter($oi,function($li){return!is_object($li);});if($ef){$this->error
.=lang(91,$xe)."<br>";$oi=array_diff_key($oi,$ef);}$xk=get_setting("plugins","adminer_config");foreach($oi
as$w=>$li){if($li
instanceof
Plugin&&$li::$optional){$kk=idx($xk,get_class($li));if($kk!==null?!$kk:!$li->enabled){$this->disabled[]=$li;unset($oi[$w]);}}}$this->drivers=array_diff_key(SqlDriver::$drivers,$Fc);$this->plugins=$oi;$ka=new
Adminer;$oi[]=$ka;$Vi=new
\ReflectionObject($ka);foreach($Vi->getMethods()as$yg){foreach($oi
as$li){$B=$yg->getName();if(method_exists($li,$B))$this->hooks[$B][]=$li;}}}function
includeOnce($m){return
include_once"./$m";}static
function
pluginName($li){return
preg_replace('~^ Adminer\\\\? ~','',preg_replace('~[A-Z]~',' $0',get_class($li)));}static
function
describe($li){$oc=(method_exists($li,'description')?$li->description():"");if(!$oc){$Vi=new
\ReflectionObject($li);if(preg_match('~^/[\s*]+(.+?)(?:\s*\*/)?$~m',$Vi->getDocComment(),$A))$oc=$A[1];}$sj=(method_exists($li,'screenshot')?$li->screenshot():"");return
h($oc).($sj?($oc?" ":"")."(<a href='".h($sj)."'".target_blank().">".lang(92)."</a>)":"");}static
function
checksum($m){$Dd=str_replace("\r","",file_get_contents($m));$Dd=preg_replace('~\n\tprotected \$translations = array\(.*?\n\t\);~s','',$Dd);return
dechex(crc32($Dd));}function
checksums(){$Fd=array_values($this->driverFiles);foreach($this->plugins
as$li){$Vi=new
\ReflectionObject($li);$Fd[]=$Vi->getFileName();}$K=[];foreach($Fd
as$m)$K[basename($m,'.php')]=self::checksum($m);return$K;}static
function
officialChecksums(){return['adminer.js'=>'a0599090','backward-keys'=>'1c017d59','before-unload'=>'9674d220','config'=>'bd5d79e5','dark-switcher'=>'8c201319','database-hide'=>'e304a899','designs'=>'c0a56b18','donation'=>'365aa745','dump-alter'=>'896b579e','dump-bz2'=>'c0d6de78','dump-date'=>'512aad63','dump-json'=>'f8aa6b99','dump-xml'=>'aedd2d3a','dump-zip'=>'96882e78','edit-foreign'=>'d04a0ac8','edit-textarea'=>'a178d7d9','editor-setup'=>'a7dc3a37','editor-views'=>'5c12b185','enum-option'=>'e9005cb0','file-upload'=>'e7f2b388','foreign-system'=>'634ce119','frames'=>'b0e1d11a','highlight-codemirror'=>'ada4b569','highlight-monaco'=>'95cf93b3','highlight-prism'=>'19933b19','import-csv'=>'ecdf0092','login-ip'=>'4d174fea','login-otp'=>'66bd013d','login-passkey'=>'a73c386f','login-password-less'=>'e150daac','login-reverse-proxy'=>'24558ea2','login-servers'=>'19c42e45','login-ssl'=>'c49b04dc','login-table'=>'811f8cef','menu-links'=>'55b9b15c','name-patterns'=>'84c10d09','remote-color'=>'c5e74631','row-numbers'=>'1ad1b6cf','select-email'=>'c33a2661','select-expression'=>'b6a4b3f1','select-foreign'=>'2c6bb6c3','select-image'=>'19dd2499','slugify'=>'7b422f0e','sql-gemini'=>'d65d01df','sql-log'=>'b9aa4ea6','sql-url-length'=>'cd70f1a0','table-indexes-structure'=>'e0b1433','table-structure'=>'f71ec61b','tables-filter'=>'2729bf7','timeout'=>'9e9bce60','version-github'=>'627cadf9','version-noverify'=>'966937e9','clickhouse'=>'79f6dd80','elastic'=>'b7e4a70d','firebird'=>'5f3d9493','igdb'=>'39c028f6','imap'=>'35808394','mongo'=>'d5e5b785','redis'=>'c2f04eae','simpledb'=>'9eb464cf',];}function
__call($B,array$Qh){$_a=[];foreach($Qh
as$w=>$X)$_a[]=&$Qh[$w];$K=null;foreach($this->hooks[$B]as$li){$Y=call_user_func_array([$li,$B],$_a);if($Y!==null){if(!self::$append[$B])return$Y;$K=$Y+(array)$K;}}return$K;}}abstract
class
Plugin{static$optional=false;var$enabled=true;protected$translations=[];function
disable(){$this->enabled=false;return$this;}function
description(){return$this->lang('');}function
screenshot(){return"";}protected
function
lang($t,$C=null){$_a=func_get_args();$_a[0]=idx($this->translations[LANG],$t)?:$t;return
call_user_func_array('Adminer\lang_format',$_a);}}class
Password{private$password_hash;private$password_matches=null;function
__construct($ci){$this->password_hash=$ci;}function
description(){return
lang(93);}function
credentials(){$F=get_password();return[SERVER,$_GET["username"],($this->passwordMatches($F)&&!password_required()?"":$F)];}function
login($Uf,$F){if($this->passwordMatches($F))return
true;if(!Driver::$passwords||!password_required())return
false;}protected
function
passwordMatches($F){if($this->password_matches===null)$this->password_matches=(function_exists('password_verify')&&password_verify(strval($F),$this->password_hash));return$this->password_matches;}}Adminer::$instance=(function_exists('adminer_object')?adminer_object():(is_dir("adminer-plugins")||file_exists("adminer-plugins.php")?new
Plugins(null):new
Adminer));define('Adminer\JUSH',Driver::$jush);define('Adminer\SERVER',"".$_GET[DRIVER]);define('Adminer\DB',"$_GET[db]");define('Adminer\ME',preg_replace('~\?.*~','',relative_uri()).'?'.(sid()?SID.'&':'').($_GET["ext"]?"ext=".url_escape($_GET["ext"]).'&':'').(isset($_GET[DRIVER])?DRIVER."=".url_escape(SERVER).'&':'').(isset($_GET["username"])?"username=".url_escape($_GET["username"]).'&':'').(isset($_GET["db"])?'db='.url_escape(DB).'&'.(isset($_GET["ns"])?"ns=".url_escape($_GET["ns"])."&":""):''));if(isset($_GET["manifest"])){header("Content-Type: application/manifest+json; charset=utf-8");header("Cache-Control: no-cache");echo
json_encode(adminer()->manifest(),JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);exit;}function
page_header($bl,$j="",$Wa=[],$cl="",$Xg=false,$Bc=""){if($Xg){header("HTTP/1.1 404 Not Found");$j=($j?:lang(94));}page_headers();if(is_ajax()&&$j){page_messages($j);exit;}if(!ob_get_level())ob_start('ob_gzhandler',4096);$dl=$bl.($cl!=""?": $cl":"");$el=strip_tags($dl.(SERVER!=""&&SERVER!="localhost"?h(" - ".SERVER):"")." - ".adminer()->name());echo'<!DOCTYPE html>
<html lang=\'',LANG,'\' dir=\'',lang(95),'\' class=\'',lang(95),' nojs\'>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="robots" content="noindex">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>',$el,'</title>
<link rel="stylesheet" href="',h(preg_replace("~\\?.*~","",ME)."?file=default.css&version=6.3.2+af751dcd"),'">
';$Sb=adminer()->css();if(is_int(key($Sb)))$Sb=array_fill_keys($Sb,'light');$pe=in_array('light',$Sb)||in_array('',$Sb);$ne=in_array('dark',$Sb)||in_array('',$Sb);$Wb=($pe?($ne?null:false):($ne?:null));$mg=" media='(prefers-color-scheme: dark)'";if($Wb!==false)echo"<link rel='stylesheet'".($Wb?"":$mg)." href='".h(preg_replace("~\\?.*~","",ME)."?file=dark.css&version=6.3.2+af751dcd")."'>\n";echo"<meta name='color-scheme' content='".($Wb===null?"light dark":($Wb?"dark":"light"))."'>\n",script_src(preg_replace("~\\?.*~","",ME)."?file=functions.js&version=6.3.2+af751dcd");if(adminer()->head($Wb))echo"<link rel='icon' href='data:image/gif;base64,"."R0lGODlhEAAQAJEAAAQCBPz+/PwCBAROZCH5BAEAAAAALAAAAAAQABAAAAI2hI+pGO1rmghihiUdvUBnZ3XBQA7f05mOak1RWXrNq5nQWHMKvuoJ37BhVEEfYxQzHjWQ5qIAADs='>\n","<link rel='apple-touch-icon' href='".h(preg_replace("~\\?.*~","",ME)."?file=logo.svg&version=6.3.2+af751dcd")."'>\n";if(adminer()->manifest())echo"<link rel='manifest' href='".h(preg_replace('~\?.*~','',ME)."?manifest=")."' crossorigin='use-credentials'>\n";foreach($Sb
as$Ol=>$Bg){$b=($Bg=='dark'&&!$Wb?$mg:($Bg=='light'&&$ne?" media='(prefers-color-scheme: light)'":""));echo"<link rel='stylesheet'$b href='".h($Ol)."'>\n";}echo"\n<body class='";adminer()->bodyClass();echo"'>\n",script((isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"onload = partial(verifyVersion, '".VERSION."');\n")."
const offlineMessage = '".js_escape(lang(96))."';
const numberFormat = '".js_escape(lang(6))."';
const numberDigits = '".js_escape(lang(7))."';
const urlSeparators = '".js_escape(ini_get("arg_separator.input"))."';"),"<div id='help' class='jush-".JUSH." jsonly hidden'".on('mouseover','helpKeep').on('mouseout','helpMouseout')."></div>\n","<div id='content'>\n","<span id='menuopen' class='jsonly'".on('click','menuToggle')."><button title='".lang(97)."' class='icon icon-move' aria-expanded='false'></button></span>\n";if($Wa!==null){$rf=(class_exists('Adminer\Db')&&connection());$z=substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1);echo'<p id="breadcrumb">'.($rf?jump_input():'').'<a href="'.h($z?:".").'">'.get_driver(DRIVER).'</a> » ';$z=substr(preg_replace('~&(db|ns)=[^&]*~','',ME),0,-1);$O=adminer()->serverName(SERVER);$O=($O!=""?$O:lang(98));if($Wa===false)echo"$O\n";else{echo"<a href='".h($z.(DB!=""&&support("single_db")?"&db=":""))."' accesskey='1' title='Alt+Shift+1'>$O</a> » ";$xj="";if(is_string($Wa)){$xj=$Wa;$Wa=[];}if($_GET["ns"]!=""||(DB!=""&&is_array($Wa))){$cc="$z&db=".url_escape(DB).(support("scheme")?"&ns=":"").(support("single_table")?"&select=":"");echo'<a href="'.h($cc.($_GET["ns"]==""?$xj:"")).'">'.h(DB).'</a> » ';}if(is_array($Wa)){if($_GET["ns"]!="")echo'<a href="'.h(substr(ME,0,-1).$xj).'">'.h($_GET["ns"]).'</a> » ';foreach($Wa
as$w=>$X){$nc=(is_array($X)?$X[1]:h($X));if($nc!="")echo"<a href='".h(ME."$w=").url_escape(is_array($X)?$X[0]:$X)."'>$nc</a> » ";}}echo"$bl\n";}if($rf){echo"<form id='jump-form'>\n";hidden_fields_get();echo(DB!=""?input_hidden("db",DB):""),(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""),"</form>\n",script("jumpSetup();");}}echo"<h2>$dl$Bc</h2>\n","<div id='ajaxstatus' role='status' class='jsonly'></div>\n";restart_session();page_messages($j);adminer()->serviceWorker();$g=&get_session("dbs");if(DB!=""&&$g&&!in_array(DB,$g,true))$g=null;stop_session();define('Adminer\PAGE_HEADER',1);ob_flush();flush();if($Xg){page_footer($Xg===true?"":$Xg);exit;}}function
service_worker(){$Yi=has_passwords();$rb=($Yi?"navigator.serviceWorker.register('".js_escape(preg_replace('~\?.*~','',ME)."?file=worker.js&version=6.3.2+af751dcd")."', {scope: location.pathname}).catch(() => {});":"navigator.serviceWorker.getRegistration().then(registration => registration && registration.unregister());
	caches.keys().then(keys => keys.forEach(key => key.startsWith('adminer-') && caches.delete(key)));");echo
script("if (navigator.serviceWorker) {\n\t$rb\n}");}function
has_passwords(){foreach((array)$_SESSION["pwds"]as$Mj){foreach($Mj
as$Wl){foreach($Wl
as$F){if($F!==null)return
true;}}}return
false;}function
page_headers(){header("Content-Type: text/html; charset=utf-8");header("Cache-Control: no-cache");header("X-Frame-Options: deny");header("X-XSS-Protection: 0");header("X-Content-Type-Options: nosniff");header("Referrer-Policy: origin-when-cross-origin");foreach(adminer()->csp(csp())as$Rb){$te=[];foreach($Rb
as$w=>$X)$te[]="$w $X";header("Content-Security-Policy: ".implode("; ",$te));}adminer()->headers();}function
csp(){return[["script-src"=>"'self' 'unsafe-inline' 'nonce-".get_nonce()."' 'strict-dynamic'","connect-src"=>"'self' https://www.adminer.org","frame-src"=>"https://www.adminer.org","object-src"=>"'none'","base-uri"=>"'none'","form-action"=>"'self'",],];}function
design_checksums(){$Tl=[];foreach(array_keys(adminer()->css())as$Ol)$Tl[preg_replace('~\?.*~','',$Ol)]=true;$K=[];foreach(["adminer.css","adminer-dark.css"]as$m){if($Tl[$m]&&file_exists($m)){preg_match('~^/\* Adminer design ([-\w]+) \*/~',file_get_contents($m),$A);$K[$m]=[(string)$A[1],Plugins::checksum($m)];}}return$K;}function
official_design_checksums(){return['adminer-dark/adminer-dark.css'=>'a26bcd7b','brade/adminer.css'=>'be4161f0','bueltge/adminer.css'=>'1a8f00b4','cpanel/adminer.css'=>'59ce604e','dracula/adminer-dark.css'=>'cfaf61dd','esterka/adminer.css'=>'1f805f36','flat/adminer.css'=>'49a61af9','galkaev/adminer-dark.css'=>'16c46f94','haeckel/adminer.css'=>'147a3565','hever/adminer.css'=>'c9d1d11c','konya/adminer.css'=>'2b409696','lavender-light/adminer.css'=>'bf03f5d7','lucas-sandery/adminer.css'=>'6596353','mancave/adminer-dark.css'=>'d9169f12','mvt/adminer.css'=>'ebd3afdc','nette/adminer.css'=>'a8babfc5','ng9/adminer.css'=>'488583cf','nicu/adminer.css'=>'bded6cdf','pappu687/adminer.css'=>'b58d128c','paranoiq/adminer.css'=>'64d27e5','pepa-linha/adminer.css'=>'baf25f0','pokorny/adminer.css'=>'ee9eea6d','price/adminer.css'=>'81be9a85','rmsoft/adminer.css'=>'6cd4a237','rmsoft_blue-dark/adminer.css'=>'32102a8','rmsoft_blue/adminer.css'=>'7d8d5b18','win98/adminer.css'=>'d20077a7',];}function
version_iframe(){return(isset($_COOKIE["adminer_version"])||!adminer()->verifyVersion()?"":"<noscript><iframe sandbox src='https://www.adminer.org/version/?current=".VERSION."&amp;noscript=1'></iframe></noscript>");}function
get_nonce(){static$Wg;if(!$Wg)$Wg=base64_encode(rand_string());return$Wg;}function
page_messages($j){$Nl=preg_replace('~^[^?]*~','',$_SERVER["REQUEST_URI"]);$tg=idx($_SESSION["messages"],$Nl);if($tg){echo"<div class='message'>".implode("</div>\n<div class='message'>",$tg)."</div>".script("messagesPrint();");unset($_SESSION["messages"][$Nl]);}if($j)echo"<div class='error'>$j</div>\n";if(adminer()->error)echo"<div class='error'>".adminer()->error."</div>\n";}function
page_footer($Ag=""){echo"</div>\n\n<div id='foot' class='foot'>\n<div id='menu'>\n";adminer()->navigation($Ag);echo"</div>\n";if($Ag!="auth")echo'<form method="post">
<p class="logout">
<span title="',lang(40),'">',h($_GET["username"])."\n",'</span>
<input type=\'submit\' name=\'logout\' value=\'',lang(99),'\' id=\'logout\'>
',adminer()->donation()."\n",input_token(),'</form>
';echo"</div>\n\n",script("setupSubmitHighlight(document);");}function
int32($Jg){while($Jg>=2147483648)$Jg-=4294967296;while($Jg<=-2147483649)$Jg+=4294967296;return(int)$Jg;}function
long2str(array$W,$im){$nj='';foreach($W
as$X)$nj
.=pack('V',$X);if($im)return
substr($nj,0,end($W));return$nj;}function
str2long($nj,$im){$W=array_values(unpack('V*',str_pad($nj,4*ceil(strlen($nj)/4),"\0")));if($im)$W[]=strlen($nj);return$W;}function
xxtea_mx($tm,$sm,$uk,$tf){return
int32((($tm>>5&0x7FFFFFF)^$sm<<2)+(($sm>>3&0x1FFFFFFF)^$tm<<4))^int32(($uk^$sm)+($tf^$tm));}function
encrypt_string($ok,$w){if($ok=="")return"";$w=array_values(unpack("V*",pack("H*",md5($w))));$W=str2long($ok,true);$Jg=count($W)-1;$tm=$W[$Jg];$sm=$W[0];$H=floor(6+52/($Jg+1));$uk=0;while($H-->0){$uk=int32($uk+0x9E3779B9);$Mc=$uk>>2&3;for($Lh=0;$Lh<$Jg;$Lh++){$sm=$W[$Lh+1];$Ig=xxtea_mx($tm,$sm,$uk,$w[$Lh&3^$Mc]);$tm=int32($W[$Lh]+$Ig);$W[$Lh]=$tm;}$sm=$W[0];$Ig=xxtea_mx($tm,$sm,$uk,$w[$Lh&3^$Mc]);$tm=int32($W[$Jg]+$Ig);$W[$Jg]=$tm;}return
long2str($W,false);}function
decrypt_string($ok,$w){if($ok=="")return"";if(!$w)return
false;$w=array_values(unpack("V*",pack("H*",md5($w))));$W=str2long($ok,false);$Jg=count($W)-1;$tm=$W[$Jg];$sm=$W[0];$H=floor(6+52/($Jg+1));$uk=int32($H*0x9E3779B9);while($uk){$Mc=$uk>>2&3;for($Lh=$Jg;$Lh>0;$Lh--){$tm=$W[$Lh-1];$Ig=xxtea_mx($tm,$sm,$uk,$w[$Lh&3^$Mc]);$sm=int32($W[$Lh]-$Ig);$W[$Lh]=$sm;}$tm=$W[$Jg];$Ig=xxtea_mx($tm,$sm,$uk,$w[$Lh&3^$Mc]);$sm=int32($W[0]-$Ig);$W[0]=$sm;$uk=int32($uk-0x9E3779B9);}return
long2str($W,true);}$ji=[];if($_COOKIE["adminer_permanent"]){foreach(explode(" ",$_COOKIE["adminer_permanent"])as$X){list($w)=explode(":",$X);$ji[$w]=$X;}}function
add_invalid_login(){$Oa=get_temp_dir()."/adminer-invalid";foreach(glob("$Oa*")?:[$Oa]as$m){$o=file_open_lock($m);if($o)break;}if(!$o)$o=file_open_lock("$Oa-".rand_string());if(!$o)return;$gf=json_decode(stream_get_contents($o),true);$Yk=time();if($gf){foreach($gf
as$hf=>$X){if($X[0]<$Yk)unset($gf[$hf]);}}$ef=&$gf[adminer()->bruteForceKey()];if(!$ef)$ef=[$Yk+30*60,0];$ef[1]++;file_write_unlock($o,json_encode($gf));}function
check_invalid_login(array&$ji){$gf=[];foreach(glob(get_temp_dir()."/adminer-invalid*")as$m){$o=file_open_lock($m);if($o){$gf=json_decode(stream_get_contents($o),true);file_unlock($o);break;}}$w=adminer()->bruteForceKey();$ef=idx($gf,$w,[]);$Vg=($ef[1]>29?$ef[0]-time():0);if($Vg>0){$j=lang(100,ceil($Vg/60));if($_SERVER["HTTP_X_FORWARDED_FOR"]!=""&&$w==$_SERVER["REMOTE_ADDR"])$j
.='<br>'.lang(101,'<b>login-reverse-proxy</b>'," href='https://www.adminer.org/plugins/?version=".VERSION."'".target_blank());auth_error($j,$ji,false);}}function
password_required(){static$K;if($K===null){$K=(bool)get_session("password_required");if(!$K){$Qb=adminer()->credentials();$K=!is_object(Driver::connect($Qb[0],$Qb[1],""));if($K)set_session("password_required",true);}}return$K;}function
require_password_link($F){$Fg="<a href='https://www.adminer.org/password/'".target_blank().">".lang(102)."</a>";if(!function_exists('password_hash'))return" $Fg";$mi=($F!==null?$F:base64_encode(substr(hex2bin(rand_string()),0,12)));$se=password_hash($mi,PASSWORD_DEFAULT);$m="adminer-plugins.php";$od=file_exists("adminer-plugins.php");if($od)$df=($F!==null?lang(103,"<b>$m</b>"):lang(104,"<b>$m</b>","<b>$mi</b>"));else{$m="<button name='password_less' value='".h($se)."' class='link'>$m</button>";$df=($F!==null?lang(105,$m):lang(106,$m,"<b>$mi</b>"));}$Of="\t<a>new</a> Adminer\\Password(<span class='jush-apo'>'".h($se)."'</span>),";$K="<p>$df
<pre><code class='jush'>".($od?$Of:"&lt;?php\n<a>return</a> <a>array</a>(\n$Of\n);")."</code></pre>
<p>$Fg
";return" <a href='#password-less' class='toggle'>".lang(107)."</a>
<div id='password-less' class='hidden'>".($od?$K:"<form method='post'>\n".$K.input_token()."</form>")."</div>";}if(preg_match('~^[-\w$./]+$~',$_POST["password_less"])&&verify_token()){header("Content-Type: application/octet-stream");header("Content-Disposition: attachment; filename=adminer-plugins.php");echo"<?php\nreturn array(\n\tnew Adminer\\Password('$_POST[password_less]'),\n);\n";exit;}$Ga=$_POST["auth"];if($Ga&&(!adminer()->verifyLoginToken()||verify_token())){session_regenerate_id();$dm=$Ga["driver"];$O=$Ga["server"];$Vl=$Ga["username"];$F=(string)$Ga["password"];$h=$Ga["db"];set_password($dm,$O,$Vl,$F);$_SESSION["db"][$dm][$O][$Vl][$h]=true;if($Ga["permanent"]){$w=implode("-",array_map('base64_encode',[$dm,$O,$Vl,$h]));$Bi=adminer()->permanentLogin(true);$ji[$w]="$w:".base64_encode($Bi?encrypt_string($F,$Bi):"");cookie("adminer_permanent",implode(" ",$ji));}if(!array_diff(array_keys($_POST),["auth","token"])||$dm!=DRIVER||$O!=SERVER||$Vl!==$_GET["username"]||$h!=DB)redirect(auth_url($dm,$O,$Vl,$h));}elseif($_POST["logout"]&&(!$_SESSION["token"]||verify_token())){Driver::disconnect();foreach(["pwds","db","dbs","queries"]as$w)set_session($w,null);unset_permanent($ji);redirect(substr(preg_replace('~\b(username|db|ns)=[^&]*&~','',ME),0,-1),lang(108).' '.lang(109," href='https://www.adminer.org/donation/'".target_blank()));}elseif($ji&&!$_SESSION["pwds"]){session_regenerate_id();$Bi=adminer()->permanentLogin();foreach($ji
as$w=>$X){list(,$ob)=explode(":",$X);list($dm,$O,$Vl,$h)=array_map('base64_decode',explode("-",$w));set_password($dm,$O,$Vl,decrypt_string(base64_decode($ob),$Bi));$_SESSION["db"][$dm][$O][$Vl][$h]=true;}}function
unset_permanent(array&$ji){foreach($ji
as$w=>$X){list($dm,$O,$Vl,$h)=array_map('base64_decode',explode("-",$w));if($dm==DRIVER&&$O==SERVER&&$Vl==$_GET["username"]&&$h==DB)unset($ji[$w]);}cookie("adminer_permanent",implode(" ",$ji));}function
auth_error($j,array&$ji,$ff=true){$Nj=session_name();if(isset($_GET["username"])){header("HTTP/1.1 403 Forbidden");if(($_COOKIE[$Nj]||$_GET[$Nj])&&!$_SESSION["token"])$j=lang(110);elseif($ff&&($F=get_password())!==null){restart_session();add_invalid_login();if($F===false)$j
.=($j?'<br>':'').lang(111,target_blank(),'<code>permanentLogin()</code>');set_password(DRIVER,SERVER,$_GET["username"],null);unset_permanent($ji);}}if(!$_COOKIE[$Nj]&&$_GET[$Nj]&&ini_bool("session.use_only_cookies"))$j=lang(112);$Qh=session_get_cookie_params();cookie("adminer_key",($_COOKIE["adminer_key"]?:rand_string()),$Qh["lifetime"]);if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();page_header(lang(42),$j,null);echo"<form method='post'>\n","<div>";if($_SERVER["HTTP_SEC_FETCH_SITE"]=="same-origin"&&hidden_fields($_POST,["auth","token"]))echo"<p class='message'>".lang(113)."\n";echo
input_token(),"</div>\n";adminer()->loginForm();echo"</form>\n";page_footer("auth");exit;}if(isset($_GET["username"])&&!class_exists('Adminer\Db')){unset($_SESSION["pwds"][DRIVER]);unset_permanent($ji);page_header(lang(114),lang(115,implode(", ",Driver::$extensions)),false);page_footer("auth");exit;}$Db='';if(isset($_GET["username"])&&is_string(get_password())){check_invalid_login($ji);$Qb=adminer()->credentials();$Db=Driver::connect($Qb[0],$Qb[1],$Qb[2]);if(is_object($Db)){Db::$instance=$Db;Driver::$instance=new
Driver($Db);if($Db->flavor)save_settings(["vendor-".DRIVER."-".SERVER=>get_driver(DRIVER)]);}}$Uf=null;if(!is_object($Db)||($Uf=adminer()->login($_GET["username"],get_password()))!==true){$j=(is_string($Db)?nl_br(h($Db)):(is_string($Uf)?$Uf:lang(116))).(preg_match('~^ | $~',get_password())?'<br>'.lang(117):'');auth_error($j,$ji);}if($_POST["logout"]&&$_SESSION["token"]&&!verify_token()){page_header(lang(99),lang(118));page_footer("db");exit;}if(!is_string($_SESSION["token"]))$_SESSION["token"]=rand_string();stop_session(true);$j='';if($_POST){if(!verify_token()){header("HTTP/1.1 403 Forbidden");$j=lang(118).' '.lang(119);}}elseif($_SERVER["REQUEST_METHOD"]=="POST"){header("HTTP/1.1 413 Content Too Large");$j=lang(120,"<b>post_max_size</b>");if(isset($_GET["sql"]))$j
.=' '.lang(121);}function
print_select_result($J,$f=null,array$_h=[],&$y=0,&$Nc=false){$Qf=[];$v=[];$e=[];$U=[];$zi=[];$Rc=[];$_l=[];$K=[];$Cg=$Nc;$Nc=false;for($r=0;(!$y||$r<$y)&&is_array($L=$J->fetch_row());$r++){if(!$r){echo"<div class='scrollable'>\n","<table class='nowrap odds'".($Cg?on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown'):"").">\n","<thead><tr>";for($pf=0;$pf<count($L);$pf++){$k=$J->fetch_field();$B=$k->name;$S=(isset($k->table)?$k->table:"");$zh=(isset($k->orgtable)?$k->orgtable:"");$yh=(isset($k->orgname)?$k->orgname:$B);$zl=driver()->typeName($k);if($_h&&JUSH=="sql")$Qf[$pf]=($B=="table"?"table=":($B=="possible_keys"?"indexes=":null));elseif($zh!=""){$qa=($S!=""?$S:$zh);if($S!="")$K[$S]=$zh;if(!isset($v[$qa])){if(!isset($zi[$zh])){$zi[$zh]=[];foreach(indexes($zh,$f)as$u){if($u["type"]=="PRIMARY"){$zi[$zh]=array_flip($u["columns"]);break;}}}$U[$qa]=$zh;$v[$qa]=$zi[$zh];$e[$qa]=$zi[$zh];}if(isset($e[$qa][$yh])){unset($e[$qa][$yh]);$v[$qa][$yh]=$pf;$Qf[$pf]=$qa;}elseif($Cg&&isset($k->orgname)&&$k->db==DB&&!is_blob(["type"=>$zl]))$Rc[$pf]=[$qa,$yh,preg_match('~text|json|lob~',$zl)];}$_l[$pf]=$zl;echo"<th title='".h(trim(($zh!=""?"$zh.$yh":($k->name!=$yh?$yh:""))." ".$zl))."'>".h($B).($_h?'':"");}foreach($Rc
as$pf=>$ab){if($e[$ab[0]])unset($Rc[$pf]);}echo"<tbody>\n";}$Je=[];foreach($v
as$qa=>$u){if($u&&!$e[$qa]){$t="";foreach($u
as$c=>$pf){if($L[$pf]===null){$t=null;break;}$t
.="&where[".url_escape(bracket_escape($c))."]=".url_escape($L[$pf]);}$Je[$qa]=$t;}}echo"<tr>";foreach($L
as$w=>$X){$z="";if(isset($Qf[$w])){if($_h&&JUSH=="sql"){$S=$L[array_search("table=",$Qf)];$z=ME.$Qf[$w].url_escape($_h[$S]!=""?$_h[$S]:$S);}elseif(idx($Je,$Qf[$w])!==null)$z=ME."edit=".url_escape($U[$Qf[$w]]).$Je[$Qf[$w]];}$Fe=select_value($X,$z,['type'=>(preg_match('~binary~',$_l[$w])?'blob':$_l[$w])],null);$b="";$ab=idx($Rc,$w);if($ab&&idx($Je,$ab[0])!==null&&is_utf8($X)){$Nc=true;$b=" data-name='".h("val[".bracket_escape($U[$ab[0]])."][".bracket_escape(substr($Je[$ab[0]],1))."][".bracket_escape($ab[1])."]")."' data-text='".($ab[2]?1:0)."'".(html_entity_decode(strip_tags($Fe),ENT_QUOTES,"UTF-8")!==$X?" data-value='".h($X)."'":"");}echo"<td".(preg_match(number_type(),$_l[$w])?" class='number'":"")."$b>$Fe";}}$y=$r;echo($r?"</table>\n</div>":"<p class='message'>".lang(22))."\n";return$K;}function
textarea($B,$Y,$M=10,$vb=80,$sf=JUSH,$fd=0){echo"<textarea name='".h($B)."' rows='$M' cols='$vb' class='sqlarea jush-".h($sf)."' spellcheck='false' wrap='off'".($fd?" data-error-line='$fd'":"").">\n";if(is_array($Y)){foreach($Y
as$X)echo
h($X[0])."\n\n\n";}else
echo
h($Y);echo"</textarea>";}function
select_input($b,array$uh,$Y="",$ki=""){if($uh&&$Y!=""&&!isset($uh[$Y]))$uh=[$Y=>$Y]+$uh;$Ok=($uh?"select":"input");return"<$Ok$b".($uh?"><option value=''>$ki".optionlist($uh,$Y,true)."</select>":" size='10' value='".h($Y)."' placeholder='$ki'>");}function
json_row($w,$X=null,$id=true){static$Jd=true;if($Jd)echo"{";if($w!=""){echo($Jd?"":",")."\n\t\"".addcslashes($w,"\r\n\t\"\\/").'": '.($X!==null?($id?'"'.addcslashes($X,"\r\n\"\\/").'"':$X):'null');$Jd=false;}else{echo"\n}\n";$Jd=true;}}function
flat_collations(){$ub=collations();return(is_array(reset($ub))?call_user_func_array('array_merge',array_values($ub)):$ub);}function
edit_type($w,array$k,array$ub,array$Qd=[],array$vd=[]){$V=(string)$k["type"];echo"<td><select name='".h($w)."[type]' class='type' aria-labelledby='label-type'".on_help_value().">";if($V&&!array_key_exists($V,driver()->types())&&!isset($Qd[$V])&&!in_array($V,$vd))$vd[]=$V;$pk=driver()->structuredTypes();if($Qd)$pk[lang(122)]=$Qd;echo
optionlist(array_merge($vd,$pk),$V),"</select><td>","<input name='".h($w)."[length]' value='".h($k["length"])."' size='3'".(!$k["length"]&&preg_match('~var(char|binary)$~',$V)?" class='required'":"")." aria-labelledby='label-length'>","<td class='options'>",($ub?"<input list='collations' name='".h($w)."[collation]'".option_types($V,'('.text_type().')$')." value='".h($k["collation"])."' placeholder='(".lang(123).")'>":''),(driver()->unsigned?"<select name='".h($w)."[unsigned]'".option_types($V,'^$|'.number_type()).'><option>'.optionlist(driver()->unsigned,$k["unsigned"]).'</select>':''),(isset($k['on_update'])?"<select name='".h($w)."[on_update]'".option_types($V,'timestamp|datetime').'>'.optionlist([""=>"(".lang(124).")","CURRENT_TIMESTAMP"],(preg_match('~^CURRENT_TIMESTAMP~i',$k["on_update"])?"CURRENT_TIMESTAMP":$k["on_update"])).'</select>':''),($Qd?"<select name='".h($w)."[on_delete]'".option_types($V,'`')."><option value=''>(".lang(125).")".optionlist(explode("|",driver()->onActions),$k["on_delete"])."</select>":"");}function
option_types($V,$_l){return" data-types='".h($_l)."'".(preg_match("~$_l~",$V)?"":" class='hidden'");}function
process_length($x){if(JUSH=="mssql"&&preg_match('~^\s*\(?\s*max\s*\)?\s*$~i',$x))return"(max)";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*(\d+)\s+(CHAR|BYTE)\s*\)?\s*$~i',$x,$A))return"($A[1] ".strtoupper($A[2]).")";if(JUSH=="oracle"&&preg_match('~^\s*\(?\s*\*\s*,\s*(-?\d+)\s*\)?\s*$~',$x,$A))return"(*,$A[1])";$cd=driver()->enumLength;return(preg_match("~^\\s*\\(?\\s*$cd(?:\\s*,\\s*$cd)*+\\s*\\)?\\s*\$~",$x)&&preg_match_all("~$cd~",$x,$Xf)?"(".implode(",",$Xf[0]).")":preg_replace('~^[0-9].*~','(\0)',preg_replace('~[^-0-9,+()[\]]~','',$x)));}function
process_in($X){$X=preg_replace('~^\s*\(\s*(.*?)\s*\)\s*$~s','\1',$X);$Mi="'(?:[^']|'')*+'";$of=(preg_match("~^\\s*$Mi(?:\\s*,\\s*$Mi)*+\\s*\$~",$X)&&preg_match_all("~$Mi~",$X,$Xf)?array_map('Adminer\idf_unescape',$Xf[0]):array_map('trim',explode(",",$X)));return"(".implode(", ",array_map('Adminer\q',$of)).")";}function
process_between($X){$Mi="('(?:[^']|'')*+')";$Oi=(preg_match("~^\\s*$Mi\\s+AND\\s+$Mi\\s*\$~i",$X,$A)?[idf_unescape($A[1]),idf_unescape($A[2])]:preg_split('~\s+AND\s+~i',trim($X)));return(count($Oi)==2?q($Oi[0])." AND ".q($Oi[1]):"NULL AND NULL");}function
process_type(array$k,$sb="COLLATE"){return" ".(is_user_type($k["type"])?idf_escape($k["type"]):$k["type"]).process_length($k["length"]).(preg_match(number_type(),$k["type"])&&in_array($k["unsigned"],driver()->unsigned)?" $k[unsigned]":"").(preg_match('~'.text_type().'~',$k["type"])&&$k["collation"]?" $sb ".(JUSH=="mssql"&&preg_match('~^\w+$~',$k["collation"])?$k["collation"]:q($k["collation"])):"");}function
process_field(array$k,array$xl){return[idf_escape(trim($k["field"])),process_type($xl),($k["null"]?" NULL":" NOT NULL"),default_value($k),(preg_match('~timestamp|datetime~',$k["type"])&&$k["on_update"]?" ON UPDATE $k[on_update]".process_length($k["length"]):(preg_match('~'.geometry_type().'~',$k["type"])&&$k["srid"]!=""?" SRID ".number($k["srid"]):"")),(support("comment")&&$k["comment"]!=""?" COMMENT ".q($k["comment"]):""),($k["auto_increment"]?auto_increment():null),];}function
default_value(array$k){if($k["default"]===null)return"";$i=str_replace("\r","",$k["default"]);$ce=$k["generated"];$R=!preg_match('~]$~',$k["length"])&&(preg_match('~char|binary|text|clob|json|enum|set|String~',$k["type"])||driver()->enumLength($k));$Rh=(JUSH=="sqlite"||(JUSH=="sql"&&$k["default_sql"]&&!preg_match("~^(current_timestamp(\\(\\d*\\))?|[bx]'[\\da-f]*')$~i",$i)));return(in_array($ce,driver()->generated)?(JUSH=="mssql"?" AS ($i)".($ce=="VIRTUAL"?"":" $ce"):" GENERATED ALWAYS AS ($i) $ce"):(preg_match('~^GENERATED ~i',$i)?" $i":" DEFAULT ".(!$k["default_sql"]&&($R||preg_match('~^(?![a-z])~i',$i))?(JUSH=="sql"&&preg_match('~text|json~',$k["type"])?"(".q($i).")":q($i)):($Rh?"($i)":$i))));}function
edit_fields(array$l,array$ub,$V="TABLE",array$Qd=[]){$l=array_values($l);$hc=(($_POST?$_POST["defaults"]:get_setting("defaults"))?"":" class='hidden'");$zb=(($_POST?$_POST["comments"]:get_setting("comments"))?"":" class='hidden'");echo"<thead><tr>\n",($V=="PROCEDURE"?"<td>":""),"<th id='label-name'>".($V=="TABLE"?lang(126):lang(127)),"<th id='label-type'>".lang(55)."<textarea id='enum-edit' rows='4' cols='12' wrap='off' hidden></textarea>".script("qs('#enum-edit').onblur = editingLengthBlur;"),"<th id='label-length'>".lang(128),"<th>".lang(129);if($V=="TABLE")echo"<th id='label-null'>NULL\n","<th><input type='radio' name='auto_increment_col' value=''><abbr id='label-ai' title='".lang(57)."'>A_I</abbr>",doc_link(['sqlite'=>"autoinc.html",]),"<th id='label-default'$hc>".lang(58),(support("comment")?"<th id='label-comment'$zb>".lang(56):"");$Df=!support("move_col");echo"<td>".icon("plus","add[".($Df?count($l):0)."]","+",lang(130),($Df?on('click','editingAddLastRow'):"")),"<tbody".on('click','editingClick').on('input','editingInput').on('keydown','editingKeydown').">\n";foreach($l
as$r=>$k){$r++;$Ah=$k[($_POST?"orig":"field")];$uc=(isset($_POST["add"][$r-1])||(isset($k["field"])&&!idx($_POST["drop_col"],$r)))&&(support("drop_col")||$Ah=="");echo"<tr".($uc?"":" hidden").">\n",($V=="PROCEDURE"?"<td>".html_select("fields[$r][inout]",explode("|",driver()->inout),$k["inout"]):"")."<th>",(support("move_col")?icon("move","","↕",lang(131))." ":"");if($uc)echo"<input name='fields[$r][field]' value='".h($k["field"])."' data-maxlength='64' autocapitalize='off' aria-labelledby='label-name'".(isset($_POST["add"][$r-1])?" autofocus":"").">";echo
input_hidden("fields[$r][orig]",$Ah);edit_type("fields[$r]",$k,$ub,$Qd);if($V=="TABLE"){echo(JUSH=="sql"&&min_version(8,99)?"<input type='number' name='fields[$r][srid]'".option_types((string)$k["type"],geometry_type())." value='".h($k["srid"])."' min='0' placeholder='(SRID)' title='SRID'>":""),"<td><label class='block'>".checkbox("fields[$r][null]",1,$k["null"],"","","","label-null")."</label>","<td><label class='block'><input type='radio' name='auto_increment_col' value='$r'".($k["auto_increment"]?" checked":"")." aria-labelledby='label-ai'></label>","<td$hc>".html_select("fields[$r][generated]",array_merge(["","DEFAULT","DEFAULT SQL"],driver()->generated),$k["generated"],"","label-default")." ";$b=" name='fields[$r][default]' aria-labelledby='label-default'";$Y=h($k["default"]);echo(preg_match('~\n~',$k["default"])?"<textarea$b rows='2' cols='30' style='vertical-align: bottom;'>\n$Y</textarea>":"<input$b value='$Y'>");if(support("comment")){$b=" name='fields[$r][comment]' data-maxlength='".(min_version(5.5)?1024:255)."' aria-labelledby='label-comment'";echo"<td$zb>".adminer()->commentInput('COLUMN',$b,$k["comment"]);}}echo"<td>",(support("move_col")?icon("plus","add[$r]","+",lang(130))." ":""),($Ah==""||support("drop_col")?icon("cross","drop_col[$r]","x",lang(132)):"");}}function
process_fields(array&$l){if($_POST["add"]){$l=array_values($l);array_splice($l,key($_POST["add"]),0,[[]]);}return$_POST["add"]||$_POST["drop_col"];}function
drop_create($Gc,$Ob,$Ic,$Uk,$Kc,$_,$sg,$qg,$rg,$jh,$Rg){if($_POST["drop"])query_redirect($Gc,$_,$sg);elseif($jh=="")query_redirect($Ob,$_,$rg);elseif(support("transaction_ddl")){driver()->begin();queries_redirect($_,$qg,queries($Gc)&&queries($Ob)&&driver()->commit());driver()->rollback();}elseif($jh!=$Rg){$Pb=queries($Ob);queries_redirect($_,$qg,$Pb&&queries($Gc));if($Pb&&$Ic)queries($Ic);}else
queries_redirect($_,$qg,queries($Uk)&&queries($Kc)&&queries($Gc)&&queries($Ob));}function
create_trigger($kh,array$L){$al=" $L[Timing] $L[Event]".(preg_match('~ OF~',$L["Event"])?" $L[Of]":"");return"CREATE TRIGGER ".idf_escape($L["Trigger"]).(JUSH=="mssql"?$kh.$al:$al.$kh).preg_replace('~[\s;]+$~',''," $L[Type]\n$L[Statement]").";";}function
q_dollar($R){$lc='$$';while(strpos($R.$lc,$lc)!=strlen($R))$lc='$_'.substr($lc,1);return$lc.$R.$lc;}function
routine_collate($tb){static$gb=[];if($tb&&!$gb){foreach(collations()as$fb=>$am){foreach((array)$am
as$X)$gb[$X]=$fb;}}return($gb[$tb]?"CHARACTER SET ".q($gb[$tb])." ":"")."COLLATE";}function
create_routine($jj,array$L){$P=[];$l=$L["fields"];ksort($l);foreach($l
as$k){if($k["field"]!=""){$Ye=(preg_match("~^(".driver()->inout.")\$~",$k["inout"])?$k["inout"]:"");$P[]="\n  ".(JUSH=="mssql"?"@$k[field]".process_type($k).($Ye?" $Ye":""):($Ye?"$Ye ":"").idf_escape($k["field"]).process_type($k,routine_collate($k["collation"])));}}$jc="";$uh=[];foreach(routine_options($jj)as$w=>$bm){$Y=idx($L["options"],$w,"");if($w=="DEFINER")$jc=($Y?" $w=".implode("@",array_map('Adminer\q',explode("@",$Y,2))):"");elseif(!$bm){if($Y!="")$uh[]="$w ".q($Y);}elseif($Y!=reset($bm)&&in_array($Y,$bm))$uh[]=$Y;}$Bf=$L["language"];$kc=preg_replace('~[\s;]+$~','',$L["definition"]);$Cc=(JUSH=="pgsql"||($Bf&&$Bf!="sql"));$Ph=($P?implode(",",$P)."\n":"");return"CREATE$jc $jj ".table(trim($L["name"])).(JUSH=="mssql"&&$jj=="PROCEDURE"?rtrim($Ph):" ($Ph)").($jj=="FUNCTION"?"\nRETURNS".process_type($L["returns"],routine_collate($L["returns"]["collation"])):"").($Bf?" LANGUAGE $Bf":"").($uh?"\n".implode(" ",$uh):"").($Cc?" AS ".q_dollar("\n".trim($kc)."\n"):(JUSH=="mssql"?"\nAS":"")."\n$kc;");}function
remove_definer($I){$jc=implode("@",array_map('Adminer\idf_escape',explode("@",logged_user(),2)));return
preg_replace('(^([A-Z =]+) DEFINER='.preg_quote($jc).')','\1',$I);}function
object_name($V,$S,array$e){return
str_replace(["{table}","{columns}"],[$S,implode("_",$e)],adminer()->namePattern($V));}function
format_foreign_key(array$n,$B=""){$h=$n["db"];$Yg=$n["ns"];return($B!=""?" CONSTRAINT ".idf_escape($B):"")." FOREIGN KEY (".implode(", ",array_map('Adminer\idf_escape',$n["source"])).") REFERENCES ".($h!=""&&$h!=$_GET["db"]?idf_escape($h).".":"").($Yg!=""&&$Yg!=$_GET["ns"]?idf_escape($Yg).".":"").idf_escape($n["table"])." (".implode(", ",array_map('Adminer\idf_escape',$n["target"])).")".(preg_match("~^(".driver()->onActions.")\$~",$n["on_delete"])?" ON DELETE $n[on_delete]":"").(preg_match("~^(".driver()->onActions.")\$~",$n["on_update"])?" ON UPDATE $n[on_update]":"").($n["deferrable"]?" $n[deferrable]":"");}function
tar_file($m,$fl){$K=pack("a100a8a8a8a12a12",$m,644,0,0,decoct($fl->size),decoct(time()));$lb=8*32;for($r=0;$r<strlen($K);$r++)$lb+=ord($K[$r]);$K
.=sprintf("%06o\0 ",$lb);echo$K,str_repeat("\0",512-strlen($K));$fl->send();echo
str_repeat("\0",511-($fl->size+511)%512);}function
doc_version(){$Kj=connection()->server_info;if(JUSH=='oracle'){preg_match('~(?:.* |^)(\d+)\.\d+\.\d+\.\d+\.\d+~s',$Kj,$A);return($A[1]>=18?$A[1]:"19");}$Xi=(JUSH=='sql'||connection()->flavor=='cockroach'?'~^\d+\.\d+~':'~^\d\.?\d~');$em=(preg_match($Xi,$Kj,$A)?$A[0]:"");if(JUSH=='mssql')return($em>=15?"sql-server-ver$em":($em==12?"azuresqldb-current":"sql-server-2017"));return$em;}function
doc_link(array$fi,$Vk="📖"){$em=doc_version();$Pl=['sql'=>"https://dev.mysql.com/doc/refman/$em/en/",'sqlite'=>"https://www.sqlite.org/",'pgsql'=>"https://www.postgresql.org/docs/".(connection()->flavor=='cockroach'?"current":$em)."/",'mssql'=>"https://learn.microsoft.com/en-us/sql/",'oracle'=>"https://docs.oracle.com/en/database/oracle/oracle-database/$em/",];if(connection()->flavor=='maria'){$Pl['sql']="https://mariadb.com/kb/en/";$fi['sql']=($fi['mariadb']?:str_replace(".html","/",$fi['sql']));}if(connection()->flavor=='cockroach'&&$fi['cockroach']){$Pl['pgsql']="https://docs.cockroachlabs.com/docs/v$em/";$fi['pgsql']=$fi['cockroach'];}return($fi[JUSH]?" <a href='".h($Pl[JUSH].$fi[JUSH].(JUSH=='mssql'?"?view=$em":""))."'".target_blank()." class='doc' title='".lang(133)."'>$Vk</a>":"");}function
db_size($h){if(!connection()->select_db($h))return"?";$K=0;foreach(table_status()as$T)$K+=$T["Data_length"]+$T["Index_length"];return
adminer()->formatSizeValue($K);}function
set_utf8mb4($Ob){static$P=false;if(!$P&&preg_match('~\butf8mb4~i',$Ob)){$P=true;echo"SET NAMES ".charset(connection()).";\n\n";}}if(DB==""&&isset($_GET["ns"]))redirect(remove_from_uri('ns'),null,301);if(!(DB!=""?connection()->select_db(DB):isset($_GET["sql"])||isset($_GET["dump"])||isset($_GET["database"])||isset($_GET["processlist"])||isset($_GET["privileges"])||isset($_GET["user"])||isset($_GET["variables"])||$_GET["script"]=="connect")){if(DB!=""||$_GET["refresh"]){restart_session();set_session("dbs",null);}if(DB!="")page_header(lang(17).": ".h(DB),adminer()->error(),true,"","db");else{if(!isset($_GET["db"])&&support("single_db")){$g=adminer()->databases();if($g)redirect(ME."db=".url_escape($g[0]));}if($_POST["db"]&&!$j)queries_redirect(substr(ME,0,-1),lang(134),drop_databases($_POST["db"]));page_header(lang(135),$j,false);echo"<p class='links'>\n";foreach(['database'=>lang(136),'privileges'=>lang(76),'processlist'=>lang(85),'variables'=>lang(86),'status'=>lang(87),]as$w=>$X){if(support($w))echo"<a href='".h(ME)."$w='>$X</a>\n";}echo"<p>".lang(137,get_driver(DRIVER),"<b>".h(connection()->server_info)."</b>","<b>".connection()->extension."</b>")."\n","<p>".lang(138,"<b>".h(logged_user())."</b>")."\n";$g=adminer()->databases();$Hd=$_GET["filter"];if($Hd!=""){foreach($g
as$w=>$h){if(stripos($h,$Hd)===false)unset($g[$w]);}}if($g){$rj=support("scheme");echo"<form method='post'>\n","<table class='checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n","<thead><tr>".(support("database")?"<td class='hover'>":"")."<th".(JUSH!='mssql'?" aria-sort='ascending'":"").">".lang(17).(get_session("dbs")!==null?" - <a href='".h(ME)."refresh=1'>".lang(139)."</a>":"")."<th>".lang(140)."<th>".lang(141)."<th>".lang(142)." - <a href='".h(ME)."dbsize=1'".on('click','ajaxSetHtml',ME."script=connect").">".lang(143)."</a>"."<tbody>\n";$g=($_GET["dbsize"]?count_tables($g):array_flip($g));foreach($g
as$h=>$U){$ij=h(preg_replace('~&db=[^&]*~','',ME))."db=".url_escape($h);$s=h("Db-".$h);echo"<tr>".(support("database")?"<td class='hover'>".checkbox("db[]",$h,in_array($h,(array)$_POST["db"]),"","","",$s):""),"<th><a href='$ij' id='$s'>".h($h)."</a>";$tb=h(db_collation($h,[]));echo"<td>".(support("database")?"<a href='$ij".($rj?"&amp;ns=":"")."&amp;database=' title='".lang(72)."'>$tb</a>":$tb),"<td align='right'><a href='$ij&amp;schema=' id='tables-".h($h)."' title='".lang(75)."'>".($_GET["dbsize"]?format_number($U):"?")."</a>","<td align='right' id='size-".h($h)."'>".($_GET["dbsize"]?db_size($h):"?"),"\n";}echo"</table>\n",(support("database")?"<div class='footer'><div>\n"."<fieldset><legend>".lang(144)." <span id='selected'></span></legend><div>\n"."<input type='hidden' name='all' value=''".on('click','countDbs').">\n"."<input type='submit' name='drop' value='".lang(145)."'".confirm().">\n"."</div></fieldset>\n"."</div></div>\n":""),input_token(),"</form>\n",script("tableCheck();");}$ka=adminer();$oi=($ka
instanceof
Plugins?$ka->plugins:[]);$Fc=($ka
instanceof
Plugins?$ka->drivers:[]);$rc=design_checksums();if($oi||$Fc||$rc){$mb=($ka
instanceof
Plugins?$ka->checksums():[]);$eh=Plugins::officialChecksums();$Kl=function($Ol){return" (<a href='$Ol'".target_blank()." class='update'>".VERSION."</a>)";};$ni=function($Dd)use($mb,$eh,$Kl){return($mb[$Dd]&&$eh[$Dd]&&$mb[$Dd]!==$eh[$Dd]?$Kl("https://www.adminer.org/plugins/?version=".VERSION):"");};echo"<div class='plugins'>\n","<h3>".lang(146)."</h3>\n<ul>\n";foreach($oi
as$li){$Vi=new
\ReflectionObject($li);$oc=Plugins::describe($li);echo"<li><b>".h(Plugins::pluginName($li))."</b>".($oc!=""?": $oc":"").$ni(basename((string)$Vi->getFileName(),'.php'))."\n";}foreach($Fc
as$s=>$B)echo"<li><b>".h($s)."</b>: ".h($B).$ni(basename((string)$ka->driverFiles[$s],'.php'))."\n";if($rc){$gh=official_design_checksums();foreach($rc
as$m=>$qc){list($B,$lb)=$qc;$fh=$gh["$B/$m"];echo"<li><b>".h($m)."</b>".h($B?": $B":"").($fh&&$fh!==$lb?$Kl("https://www.adminer.org/?version=".VERSION."#extras"):"")."\n";}}echo"</ul>\n";adminer()->pluginsLinks();echo"</div>\n";}}page_footer("db");exit;}adminer()->afterConnect();class
TmpFile{private$handler;var$size=0;function
__construct(){$this->handler=tmpfile();}function
write($Hb){$this->size+=strlen($Hb);fwrite($this->handler,$Hb);}function
send(){fseek($this->handler,0);fpassthru($this->handler);fclose($this->handler);}}if($_GET["select"]!=""&&($_POST["edit"]||$_POST["clone"])&&!$_POST["save"])$_GET["edit"]=$_GET["select"];if(isset($_GET["download"])){$a=$_GET["download"];$l=fields($a);header("Content-Type: application/octet-stream");$bm=array_merge((array)$_GET["where"],(array)$_GET["val"]);header("Content-Disposition: attachment; filename=".friendly_url("$a-".implode("_",$bm)).".".friendly_url($_GET["field"]));$N=[idf_escape($_GET["field"])];$J=driver()->select($a,$N,[where($_GET,$l)],$N);$L=($J?$J->fetch_row():[]);echo
driver()->value($L[0],$l[$_GET["field"]]);exit;}elseif(isset($_GET["table"])){$a=$_GET["table"];$l=fields($a);if(!$l)$j=adminer()->error();$T=table_status1($a);$B=adminer()->tableName($T);$j=$j?:h($T["Error"]);page_header(($l&&is_view($T)?$T['Engine']=='materialized view'?lang(147):lang(148):lang(149)).": ".($B!=""?$B:h($a)),$j,[],"",(!$l&&driver()->primary==""),($l?doc_link([JUSH=>driver()->tableHelp($a,is_view($T))]):""));$hj=[];foreach($l
as$w=>$k)$hj+=$k["privileges"];adminer()->selectLinks($T,(isset($hj["insert"])||!support("table")?"":null));$yb=$T["Comment"];if($yb!="")echo"<p class='nowrap'>".lang(56).": ".adminer()->commentValue('TABLE',$yb)."\n";if($l)adminer()->tableStructurePrint($l,$T);function
tables_links(array$U){echo"<ul>\n";foreach($U
as$L){$z=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($L["ns"]),ME);echo"<li><a href='".h($z."table=".url_escape($L["table"]))."'>".($L["ns"]!=$_GET["ns"]?"<b>".h($L["ns"])."</b>.":"").h($L["table"])."</a>";}echo"</ul>\n";}$We=driver()->inheritsFrom($a);if($We){echo"<h3>".lang(150)."</h3>\n";tables_links($We);}if(support("indexes")&&driver()->supportsIndex($T)){echo"<div>\n","<h3 id='indexes'>".lang(151)."</h3>\n";$v=indexes($a);if($v)adminer()->tableIndexesPrint($v,$T);if(driver()->supportsAlterIndex($T))echo'<p class="links hover"><a href="'.h(ME).'indexes='.url_escape($a).'">'.lang(152)."</a>\n";echo"</div>\n";}if(!is_view($T)&&driver()->supportsAlterTable($T)){if(fk_support($T)){echo"<div>\n","<h3 id='foreign-keys'>".lang(122)."</h3>\n";$Qd=foreign_keys($a);$va=function_exists('Adminer\alter_table');if($Qd){echo"<table>\n","<thead><tr><th>".lang(153)."<th>".lang(154)."<th>".lang(125)."<th>".lang(124).($va?"<td class='hover'>":"")."<tbody>\n";foreach($Qd
as$B=>$n){echo"<tr".(!is_int($B)?" title='".h($B)."'":"").">","<th><i>".implode("</i>, <i>",array_map('Adminer\h',$n["source"]))."</i>";$z=($n["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($n["db"]),ME):($n["ns"]!=""?preg_replace('~&ns=[^&]*~',"&ns=".url_escape($n["ns"]),ME):ME));echo"<td><a href='".h($z."table=".url_escape($n["table"]))."'>".($n["db"]!=""&&$n["db"]!=DB?"<b>".h($n["db"])."</b>.":"").($n["ns"]!=""&&$n["ns"]!=$_GET["ns"]?"<b>".h($n["ns"])."</b>.":"").h($n["table"])."</a>","(<i>".implode("</i>, <i>",array_map('Adminer\h',$n["target"]))."</i>)","<td>".h($n["on_delete"]),"<td>".h($n["on_update"]),($va?'<td class="hover"><a href="'.h(ME.'foreign='.url_escape($a).'&name='.url_escape($B)).'">'.lang(155).'</a>':''),"\n";}echo"</table>\n";}echo($va?'<p class="links hover"><a href="'.h(ME).'foreign='.url_escape($a).'">'.lang(156)."</a>\n":''),"</div>\n";}if(support("check")){echo"<div>\n","<h3 id='checks'>".lang(157)."</h3>\n";$ib=driver()->checkConstraints($a);if($ib){echo"<table>\n";foreach($ib
as$w=>$X)echo"<tr".($w!=$X?" title='".h($w)."'":"").">","<td><code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim($X)),80,"</code>"),"<td class='hover'><a href='".h(ME.'check='.url_escape($a).'&name='.url_escape($w))."'>".lang(155)."</a>","\n";echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'check='.url_escape($a).'">'.lang(158)."</a>\n","</div>\n";}}if(support(is_view($T)?"view_trigger":"trigger")&&driver()->supportsAlterTable($T)){echo"<div>\n","<h3 id='triggers'>".lang(159)."</h3>\n";$ul=triggers($a);if($ul){echo"<table>\n";foreach($ul
as$w=>$X){echo"<tr valign='top'><td>".h($X[0])."<td>".h($X[1])."<th>".h($w)."<td class='hover'><a href='".h(ME.'trigger='.url_escape($a).'&name='.url_escape($w))."'>".lang(155)."</a>";$jj=$X[2];if($jj){$kj=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($jj["ns"]),ME).'function='.url_escape($jj["function"]).'&name='.url_escape($jj["name"]);echo", <a href='".h($kj)."' title='".h($jj["name"])."'>".lang(160)."</a>";}echo"\n";}echo"</table>\n";}echo'<p class="links hover"><a href="'.h(ME).'trigger='.url_escape($a).'">'.lang(161)."</a>\n","</div>\n";}$Qj=driver()->shadowTables($a);if($Qj){echo"<h3 id='shadow-tables'>".lang(162)."</h3>\n";tables_links($Qj);}$Ve=driver()->inheritedTables($a);if($Ve){echo"<h3 id='partitions'>".lang(163)."</h3>\n";$Uh=driver()->partitionsInfo($a);if($Uh)echo"<p><code class='sql jush-".JUSH."'>BY ".h("$Uh[partition_by]($Uh[partition])")."</code>\n";tables_links($Ve);}}elseif(isset($_GET["schema"])){page_header(lang(75),"",[],h(DB.($_GET["ns"]?".$_GET[ns]":"")));function
schema_column($S,array$Ui,array&$e){if(!isset($e[$S])){$e[$S]=0;foreach((array)idx($Ui,$S)as$B=>$Wi){if($B!=$S)$e[$S]=max($e[$S],schema_column($B,$Ui,$e)+1);}}return$e[$S];}function
type_class($V){foreach(['char'=>'text','date'=>'time|year','binary'=>'blob','enum'=>'set',]as$w=>$X){if(preg_match("~$w|$X~",$V))return" class='$w'";}}$Fk=[];$Hk=[];$Gk=[];$Ad=[];$ba=($_GET["schema"]?:$_COOKIE["adminer_schema-".str_replace(".","_",DB)]);preg_match_all('~([^:]+):([-0-9.]+)x([-0-9.]+)(_|$)~',$ba,$Xf,PREG_SET_ORDER);foreach($Xf
as$r=>$A){$Fk[$A[1]]=[(float)$A[2],(float)$A[3]];$Hk[]="\n\t'".js_escape($A[1])."': [ $A[2], $A[3] ]";}$oj=[];$Ui=[];$Qd=[];$sa=driver()->allFields();$ye=[];$Ik=[];foreach(table_status('',true)as$S=>$T){if(!is_view($T)){if(adminer()->tableName($T)!=""&&!$T["dependent"])$Ik[$S]=$T;else$ye[$S]=true;}}foreach($Ik
as$S=>$T){$G=0;$oj[$S]["fields"]=[];foreach($sa[$S]as$k){$G+=1.25;$Ad[$S][$k["field"]]=$G;$oj[$S]["fields"][$k["field"]]=$k;}foreach(adminer()->foreignKeys($S)as$X){if($X["db"]==""&&$X["ns"]==""&&!$ye[$X["table"]]){$Qd[$S][]=$X;$Ui[$X["table"]][$S]=[];}}}$e=[];$ee=[];$qm=[];$je=[];foreach(array_keys($oj)as$B)schema_column($B,$Ui,$e);arsort($e);foreach($e
as$B=>$d){$zg=null;foreach((array)idx($Qd,$B)as$X){if($X["table"]!=$B&&$oj[$X["table"]])$zg=($zg===null?$e[$X["table"]]:min($zg,$e[$X["table"]]));}$e[$B]=max($d,(int)$zg-1);}$Kk=[];foreach($oj
as$B=>$S){$d=$e[$B];$ee[$d][]=$B;$Xk=.75*strlen($B);foreach($S["fields"]as$k)$Xk=max($Xk,.65*strlen($k["field"]));$Kk[$B]=ceil($Xk)+1;$qm[$d]=max(idx($qm,$d,0),$Kk[$B]);}foreach($Qd
as$B=>$am){foreach($am
as$X){$ie=$e[$B]+(idx($e,$X["table"],$e[$B])>$e[$B]?1:0);$je[$ie]=idx($je,$ie,0)+1;}}ksort($ee);$we=0;$pm=0;$wb=0;$yi=null;$Dk=[];foreach($ee
as$d=>$U){if($yi!==null){$wb=round($wb+$qm[$yi]+1.7+idx($je,$d,0)*.1,1);$D=[];foreach($U
as$B){$uk=0;$Nb=0;$Qg=array_keys((array)idx($Ui,$B));foreach((array)idx($Qd,$B)as$X)$Qg[]=$X["table"];foreach($Qg
as$Kg){if($oj[$Kg]&&$e[$Kg]<$d){$uk+=$oj[$Kg]["pos"][0];$Nb++;}}$D[$B]=($Nb?$uk/$Nb:$we);}asort($D);$U=array_keys($D);}$il=0;foreach($U
as$B){$G=1.25*count($oj[$B]["fields"]);$oj[$B]["pos"]=($Fk[$B]?:[$il,$wb]);$Dk[$B]=$oj[$B]["pos"][1];$il+=2.5+$G;$we=max($we,$oj[$B]["pos"][0]+2.5+$G);$pm=max($pm,round($oj[$B]["pos"][1]+$qm[$d],1));if(!$Fk[$B])$Gk[]="\n\t'".js_escape($B)."': [ ".$oj[$B]["pos"][0].", ".$oj[$B]["pos"][1]." ]";}$yi=$d;}$Hf=[];$Pa=[];foreach($Qd
as$B=>$am){foreach($am
as$X){$Qk=idx($Dk,$X["table"],$Dk[$B]);$Zj=$Dk[$B]+$qm[$e[$B]];$gj=($Qk-1>$Zj);$Ff=($gj?$Zj+1:min($Dk[$B],$Qk)-1);$Oa=idx($Pa,(string)$Ff,0);$Pa[(string)$Ff]=$Oa+1;$Ff=round($gj?min($Ff+$Oa*.1,$Qk-1):$Ff-$Oa*.1,1);while($Hf[(string)$Ff])$Ff-=.0001;$oj[$B]["references"][$X["table"]][(string)$Ff]=[$X["source"],$X["target"]];$Ui[$X["table"]][$B][(string)$Ff]=$X["target"];$Hf[(string)$Ff]=true;}}echo'<div id="schema" style="height: ',$we,'em; width: ',$pm,'em;">
<script',nonce(),'>
const tablePos = {',implode(",",$Hk)."\n",'};
const tablePosDefault = {',implode(",",$Gk)."\n",'};
const em = qs(\'#schema\').offsetHeight / ',$we,';
document.onmousemove = schemaMousemove;
document.onmouseup = event => schemaMouseup(event, \'',js_escape(DB),'\');
</script>
';foreach($oj
as$B=>$S){echo"<div class='table'".on('mousedown','schemaMousedown')." style='top: ".$S["pos"][0]."em; left: ".$S["pos"][1]."em; width: ".$Kk[$B]."em;'>",'<a href="'.h(ME).'table='.url_escape($B).'"><b>'.h($B)."</b></a>";foreach($S["fields"]as$k){$X='<span'.type_class($k["type"]).' title="'.h($k["type"].($k["length"]?"($k[length])":"").($k["null"]?" NULL":'')).'">'.h($k["field"]).'</span>';echo"<br>".($k["primary"]?"<i>$X</i>":$X);}foreach((array)$S["references"]as$Rk=>$Wi){foreach($Wi
as$Ff=>$Ri){$Gf=$Ff-$S["pos"][1];$rk=($Gf>0?"left: 100%; width: calc($Gf"."em - 100%)":"left: $Gf"."em");$pm=($Gf>0?"100%":(-$Gf)."em");$r=0;foreach($Ri[0]as$Yj)echo"\n<div class='references' title='".h($Rk)."' id='refs$Ff-".($r++)."' style='$rk"."; top: ".$Ad[$B][$Yj]."em; padding-top: .5em;'>"."<div style='border-top: 1px solid gray; width: $pm;'></div></div>";}}foreach((array)$Ui[$B]as$Rk=>$Wi){foreach($Wi
as$Ff=>$Sk){$Gf=$Ff-$S["pos"][1];$r=0;foreach($Sk
as$Pk)echo"\n<div class='references arrow' title='".h($Rk)."' id='refd$Ff-".($r++)."' style='left: $Gf"."em; top: ".$Ad[$B][$Pk]."em;'>"."<div style='height: .5em; border-bottom: 1px solid gray; width: ".(-$Gf)."em;'></div>"."</div>";}}echo"\n</div>\n";}foreach($oj
as$B=>$S){foreach((array)$S["references"]as$Rk=>$Wi){if($oj[$Rk]){foreach($Wi
as$Ff=>$Ri){$_g=$we;$fg=-10;foreach($Ri[0]as$w=>$Yj){$pi=$S["pos"][0]+$Ad[$B][$Yj];$qi=$oj[$Rk]["pos"][0]+$Ad[$Rk][$Ri[1][$w]];$_g=min($_g,$pi,$qi);$fg=max($fg,$pi,$qi);}echo"<div class='references' id='refl$Ff' style='left: $Ff"."em; top: $_g"."em; padding: .5em 0;'><div style='border-right: 1px solid gray; margin-top: 1px; height: ".($fg-$_g)."em;'></div></div>\n";}}}}echo'</div>
<p class="links"><a href="',h(ME."schema=".url_escape($ba)),'" id="schema-link">',lang(164),'</a>
';}elseif(isset($_GET["dump"])){$a=$_GET["dump"];if($_POST&&!$j){$i=["auto_increment"=>''];foreach(["type","routine","event","trigger"]as$wk){if(support($wk))$i[$wk."s"]='';}save_settings(array_intersect_key($_POST+$i,array_flip(["output","format","db_style","schema_style","table_style","data_style"])+$i),"adminer_export");$ra=(DB==""||$_GET["ns"]==="");$U=array_flip((array)$_POST["tables"])+array_flip((array)$_POST["data"]);$sd=dump_headers((count($U)==1?key($U):DB),($ra||count($U)>1));$mf=preg_match('~sql~',$_POST["format"]);if($mf){echo"-- Adminer ".VERSION." ".get_driver(DRIVER)." ".str_replace("\n"," ",connection()->server_info)." dump\n\n";if(JUSH=="sql"){echo"SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
".($_POST["data_style"]?"SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';
":"")."
";connection()->query("SET time_zone = '+00:00'");connection()->query("SET sql_mode = ''");}}$rk=$_POST["db_style"];$g=[DB];if(DB==""){$g=$_POST["databases"];if(is_string($g))$g=explode("\n",rtrim(str_replace("\r","",$g),"\n"));}foreach((array)$g
as$h){adminer()->dumpDatabase($h);if(connection()->select_db($h)){if($mf&&$rk)echo
use_sql($h,$rk).";\n\n";foreach(($_GET["ns"]===""?(array)$_POST["schemas"]:(DB!=""||!support("scheme")?[""]:adminer()->schemas()))as$oj){if($oj!=""){if(DB==""&&information_schema(DB,$oj))continue;set_schema($oj);}if($mf&&$_POST["schema_style"]&&function_exists('Adminer\use_schema_sql'))echo
use_schema_sql($_GET["ns"],$_POST["schema_style"]).";\n\n";$nk=($_POST["table_style"]||$_POST["data_style"]?table_status('',true):[]);$rd=[];$Zb=[];foreach($nk
as$B=>$T){if($ra||in_array($B,(array)$_POST["tables"]))$rd[$B]=$T;if($ra||in_array($B,(array)$_POST["data"]))$Zb[$B]=$T;}if($mf){if($_POST["table_style"]=="DROP+CREATE"&&function_exists('Adminer\drop_sql'))echo
drop_sql($rd);if($_POST["data_style"]=="TRUNCATE+INSERT"&&function_exists('Adminer\truncate_all_sql')){$vl=[];foreach($Zb
as$B=>$T){if(!is_view($T)&&!($_POST["table_style"]=="DROP+CREATE"&&isset($rd[$B])))$vl[]=$B;}echo
truncate_all_sql($vl);}$Ih="";if($_POST["types"]){foreach(types()as$s=>$V){$kc=type_definition($s);$bh=($kc["kind"]=='d'?"DOMAIN":"TYPE");if($kc["definition"])$Ih
.=($rk!='DROP+CREATE'?"DROP $bh IF EXISTS ".table($V).";;\n":"")."CREATE $bh ".table($V)." $kc[definition];\n\n";else$Ih
.="-- Could not export type ".preg_replace('~[\r\n]+~',' ',$V)."\n\n";}}if($_POST["routines"]){foreach(routines()as$L){$B=$L["ROUTINE_NAME"];$jj=$L["ROUTINE_TYPE"];$Ue=routine($L["SPECIFIC_NAME"],$jj);if($Ue["definition"]!=""){$Ob=create_routine($jj,["name"=>$B]+$Ue);set_utf8mb4($Ob);$Ih
.=($rk!='DROP+CREATE'?"DROP $jj IF EXISTS ".table($B).";;\n":"")."$Ob;\n\n";}else$Ih
.="-- Could not export ".strtolower($jj)." ".preg_replace('~[\r\n]+~',' ',$B)."\n\n";}}if($_POST["events"]){foreach(get_rows("SHOW EVENTS",null,"-- ")as$L){$Ob=remove_definer(get_val("SHOW CREATE EVENT ".idf_escape($L["Name"]),3));set_utf8mb4($Ob);$Ih
.=($rk!='DROP+CREATE'?"DROP EVENT IF EXISTS ".idf_escape($L["Name"]).";;\n":"")."$Ob;;\n\n";}}echo($Ih&&JUSH=='sql'?"DELIMITER ;;\n\n$Ih"."DELIMITER ;\n\n":$Ih);}if($_POST["table_style"]||$_POST["data_style"]){$gm=[];$Zh=[];$Li=[];foreach($nk
as$B=>$T){if(isset($nk[$T["partition_of"]]))$Zh[$T["partition_of"]][]=$B;else$Li[]=$B;}$xh=[];while($Li){$B=array_shift($Li);$xh[$B]=$nk[$B];$Li=array_merge((array)$Zh[$B],$Li);}foreach($xh
as$B=>$T){$S=array_key_exists($B,$rd);$Xb=(array_key_exists($B,$Zb)&&!array_intersect((array)$Zh[$B],array_keys($Zb)));if($S||$Xb){$fl=null;if($sd=="tar"){$fl=new
TmpFile;ob_start([$fl,'write'],1e5);}adminer()->dumpTable($B,($S?$_POST["table_style"]:""),(is_view($T)?2:0));if(is_view($T))$gm[]=$B;elseif($Xb){$l=fields($B);$N=["*"];$Kb=convert_fields($l,$l);if($Kb)$N[]=substr($Kb,2);adminer()->dumpData($B,$_POST["data_style"],"",$N);}if($mf&&$_POST["triggers"]&&$S&&($ul=trigger_sql($B)))echo"\nDELIMITER ;;\n$ul\nDELIMITER ;\n";if($sd=="tar"){ob_end_flush();tar_file((DB!=""?"":"$h/")."$B.csv",$fl);}elseif($mf)echo"\n";}}if($mf&&$_POST["table_style"]&&function_exists('Adminer\foreign_keys_sql')){foreach($rd
as$B=>$T){if(!is_view($T))echo
foreign_keys_sql($B);}}if($mf){foreach($gm
as$fm)adminer()->dumpTable($fm,$_POST["table_style"],1);}if($sd=="tar")echo
pack("x1024");}}}}adminer()->dumpFooter();exit;}page_header(lang(81),$j,($_GET["export"]!=""?["table"=>$_GET["export"]]:[]),h(DB));echo'
<form method="post">
<table class="layout">
';$dc=['','USE','DROP+CREATE','CREATE'];$pj=(JUSH=="mssql"?['','DROP+CREATE','CREATE']:$dc);$Jk=['','DROP+CREATE','CREATE'];$Yb=['','TRUNCATE+INSERT','INSERT'];if(JUSH=="sql")$Yb[]='INSERT+UPDATE';$L=get_settings("adminer_export");if(!$L)$L=["output"=>"text","format"=>"sql","db_style"=>(DB!=""?"":"CREATE"),"schema_style"=>"","table_style"=>"DROP+CREATE","data_style"=>"INSERT"];echo"<tr><th>".lang(165)."<td>".html_radios("output",adminer()->dumpOutput(),$L["output"])."\n","<tr><th>".lang(166)."<td>".html_radios("format",adminer()->dumpFormat(),$L["format"])."\n",(JUSH=="sqlite"?"":"<tr><th>".lang(17)."<td>".html_select('db_style',$dc,$L["db_style"]).(support("type")?checkbox("types",1,$L["types"],lang(0)):"").(support("routine")?checkbox("routines",1,$L["routines"],lang(77)):"").(support("event")?checkbox("events",1,$L["events"],lang(79)):"")),(function_exists('Adminer\use_schema_sql')?"<tr><th>".lang(16)."<td>".html_select('schema_style',$pj,$L["schema_style"]):""),"<tr><th>".lang(141)."<td>".html_select('table_style',$Jk,$L["table_style"]).checkbox("auto_increment",1,$L["auto_increment"],lang(57)).(support("trigger")?checkbox("triggers",1,$L["triggers"],lang(159)):""),"<tr><th>".lang(167)."<td>".html_select('data_style',$Yb,$L["data_style"]),'</table>
';adminer()->dumpPrint();echo'<p><input type=\'submit\' value=\'',lang(81),'\'>
',input_token(),'
<table',on('click','dumpClick'),'>
';$xi=[];if($_GET["ns"]===""&&support("scheme")){echo"<thead><tr><th style='text-align: left;'>","<label class='block'><input type='checkbox' id='check-schemas' checked class='jsonly' title='".lang(168)."'".on('click','formCheck','^schemas\[').">".lang(16)."</label>","<tbody>\n";foreach(adminer()->schemas()as$oj){if(!information_schema(DB,$oj))echo"<tr><td>".checkbox("schemas[]",$oj,true,$oj,"","block")."\n";}}elseif(DB!=""){$jb=($a!=""?"":" checked");echo"<thead><tr>","<th style='text-align: left;'><label class='block'><input type='checkbox' id='check-tables'$jb class='jsonly' title='".lang(168)."'".on('click','formCheck','^tables\[').">".lang(149)."</label>","<th style='text-align: right;'><label class='block'>".lang(167)."<input type='checkbox' id='check-data'$jb class='jsonly' title='".lang(168)."'".on('click','formCheck','^data\[')."></label>","<tbody>\n";$gm="";$Mk=tables_list();foreach($Mk
as$B=>$V){$wi=preg_replace('~_.*~','',$B);$jb=($a==""||$a==(substr($a,-1)=="%"?"$wi%":$B));$Ai="<tr><td>".checkbox("tables[]",$B,$jb,$B,"","block");if($V!==null&&!preg_match('~table~i',$V))$gm
.="$Ai\n";else
echo"$Ai<td align='right'><label class='block'><span id='Rows-".h($B)."'></span>".checkbox("data[]",$B,$jb)."</label>\n";$xi[$wi]++;}echo$gm;if($Mk)echo
script("ajaxSetHtml('".js_escape(ME)."script=db');");}else{$g=adminer()->databases();echo"<thead><tr><th style='text-align: left;'>","<label class='block'>".($g?"<input type='checkbox' id='check-databases'".($a==""?" checked":"")." class='jsonly' title='".lang(168)."'".on('click','formCheck','^databases\[').">":"").lang(17)."</label>","<tbody>\n";if($g){foreach($g
as$h){if(!information_schema($h)){$wi=preg_replace('~_.*~','',$h);echo"<tr><td>".checkbox("databases[]",$h,$a==""||$a=="$wi%",$h,"","block")."\n";$xi[$wi]++;}}}else
echo"<tr><td><textarea name='databases' rows='10' cols='20'></textarea>";}echo'</table>
</form>
';$Jd=true;foreach($xi
as$w=>$X){if($w!=""&&$X>1){echo($Jd?"<p>":" ")."<a href='".h(ME)."dump=".url_escape("$w%")."'>".h($w)."</a>";$Jd=false;}}}elseif(isset($_GET["sql"])){$Pf=driver()->lineComment();$ak="(?:\\s|\xEF\xBB\xBF|/\\*[\s\S]*?\\*/|(?:$Pf)[^\n]*\n?|--\r?\n)";$hk="~^(?:$ak|;)*+(ATTACH|VACUUM\\b.*\\bINTO)\\b~is";if(!$j&&$_POST["export"]&&JUSH=="sqlite"&&preg_match($hk,$_POST["query"],$A)!==0)$j=lang(169,preg_match('~ATTACH~i',$A[1])?'ATTACH':'VACUUM INTO');if(!$j&&$_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers("sql");if($_POST["format"]=="sql")echo"$_POST[query]\n";else{adminer()->dumpTable("","");adminer()->dumpData("","table",$_POST["query"]);adminer()->dumpFooter();}exit;}if(!$j&&$_POST["val"]){$na=0;$sk=true;$bb=[];$mj=0;foreach($_POST["val"]as$M)$mj+=count($M);$Ra=$mj>1&&driver()->begin();foreach($_POST["val"]as$Bk=>$M){$S=bracket_escape($Bk,true);$l=fields($S);$Ck=indexes($S);foreach($M
as$t=>$L){parse_str(bracket_escape($t,true),$Z);$Cl=[];foreach($Z["where"]as$w=>$X)$Cl[bracket_escape($w,true)]=$X;if(!$l||$Z["null"]||array_diff_key($Cl,$l)||!unique_array($Cl,$Ck)){$sk=false;break
2;}$P=[];$N=[];foreach($L
as$uf=>$X){$w=bracket_escape($uf,true);$k=idx($l,$w);if(!$k){$sk=false;break
3;}$P[idf_escape($w)]=(preg_match('~char|text~',$k["type"])||$X!=""?adminer()->processInput($k,$X):"NULL");$N[$uf]=$w;}$Ki=where($Z,$l);if(!driver()->update($S,$P," WHERE $Ki",0," ")){$sk=false;break
2;}$na+=connection()->affected_rows;$e=[];foreach($N
as$w)$e[]=idf_escape($w);$Ll=driver()->select($S,$e,[$Ki],$e);$Sg=($Ll?$Ll->fetch_row():[]);$pf=0;foreach($N
as$uf=>$w){$k=$l[$w];$qk=['type'=>(preg_match('~binary~',$k["type"])?'blob':$k["type"])];$bb["val[$Bk][$t][$uf]"]=select_value(idx($Sg,$pf++),"",$qk,null);}}}if($Ra&&$sk)$sk=driver()->commit();queries_redirect(null,lang(170,$na),$sk);if($Ra&&!$sk)driver()->rollback();page_headers();page_messages($j);foreach($bb
as$B=>$X)echo"<div data-name='".h($B)."' hidden>$X</div>\n";exit;}restart_session();$Be=&get_session("queries");$Ae=&$Be[DB];if(!$j&&$_POST["clear"]){$Ae=[];redirect(remove_from_uri("history"));}stop_session();$la=get_settings("adminer_import");if($_POST&&$la)save_settings($la,"adminer_import");page_header((isset($_GET["import"])?lang(80):lang(69)),$j);$fd=0;function
query_error_line($Vk,$hh,$I,$Of){return
substr_count(substr($Vk,0,$hh),"\n")+($Of?:substr_count(substr($I,0,strspn($I," \t\r\n")),"\n")+1);}if(!$j&&$_POST&&!(isset($_GET["import"])&&adminer()->importProcess())){$lc=driver()->delimiter;$o=false;if(!isset($_GET["import"]))$I=$_POST["query"];elseif($_POST["webfile"]){$dk=adminer()->importServerPath();$o=@fopen((file_exists($dk)?$dk:"compress.zlib://$dk.gz"),"rb");$I=($o?fread($o,1e6):false);}else$I=get_file("sql_file",true,$lc);if(is_string($I)){if(($ng=ini_bytes("memory_limit"))!="-1")ini_set("memory_limit",max($ng,strval(2*strlen($I)+memory_get_usage()+8e6)));if($I!=""&&strlen($I)<1e6){$H=$I.(preg_match("~$lc\\s*\$~",$I)?"":$lc);if(!$Ae||first(end($Ae))!=$H){restart_session();$Ae[]=[$H,time()];set_session("queries",$Be);stop_session();}}$hh=0;$Ji=0;$Wc=true;$Mb=false;$ug=false;$f=connect();if($f&&DB!=""){$f->select_db(DB);if($_GET["ns"]!="")set_schema($_GET["ns"],$f);}$xb=0;$gd=[];$Sh='[\'"'.(JUSH=="sql"?'`':(JUSH=="sqlite"?'`[':(JUSH=="mssql"?'[':''))).']|/\*|'.$Pf.'|$'.(JUSH=="pgsql"?'|\$([a-zA-Z]\w*)?\$':'');$kl=microtime(true);while($I!=""){if(!$hh&&preg_match("~^$ak*+DELIMITER\\s+(\\S+)~i",$I,$A)){$lc=preg_quote($A[1]);$I=substr($I,strlen($A[0]));$Ji+=strlen($A[0]);}elseif(!$hh&&JUSH=='pgsql'&&preg_match("~^($ak*+COPY\\s+)[^;]+\\s+FROM\\s+stdin;~i",$I,$A)){$lc="\n\\\\\\.\r?\n";$Mb=true;$hh=strlen($A[0]);}elseif(!$hh&&JUSH=='pgsql'&&preg_match("~^$ak*+\\\\connect[ \t][^\n]*~",$I,$A)){$lc="\n";$ug=true;$hh=strlen($A[0]);}else{preg_match("($lc\\s*|$Sh)",$I,$A,PREG_OFFSET_CAPTURE,$hh);list($Sd,$G)=$A[0];if(!$Sd&&$o&&!feof($o))$I
.=fread($o,1e5);else{if(!$Sd&&rtrim($I)=="")break;$hh=$G+strlen($Sd);if($Sd&&!preg_match("(^$lc)",$Sd)){$Ya=driver()->hasCStyleEscapes()||(JUSH=="pgsql"&&($G>0&&strtolower($I[$G-1])=="e"));$gi=($Sd=='/*'?'\*/':($Sd=='['?']':(preg_match("~^(?:$Pf)~",$Sd)?"\n":preg_quote($Sd).($Ya?'|\\\\.':''))));while(preg_match("($gi|\$)s",$I,$A,PREG_OFFSET_CAPTURE,$hh)){$nj=$A[0][0];if(!$nj&&$o&&!feof($o))$I
.=fread($o,1e5);else{$hh=$A[0][1]+strlen($nj);if(!$nj||$nj[0]!="\\")break;}}}else{$H=substr($I,0,$G+($Mb?3:0));$I=substr($I,$hh);$Gi=$Ji;$Ji+=$hh;$hh=0;if($Mb||$ug){$lc=driver()->delimiter;$Mb=false;$ug=false;}$rb="<code class='jush-".JUSH."'>".adminer()->sqlCommandQuery($H)."</code>";if(preg_match("~^$ak*+\$~",$H)&&!preg_match('~/\*M?!~',$H)){echo($_POST["only_errors"]?"":"<pre>$rb</pre>\n");continue;}$Wc=false;$xb++;$Ai="<pre id='sql-$xb'>$rb</pre>\n";if(JUSH=="sqlite"&&preg_match($hk,$H,$A)!==0){echo$Ai,"<p class='error'>".lang(169,preg_match('~ATTACH~i',$A[1])?'ATTACH':'VACUUM INTO')."\n";$gd[]=" <a href='#sql-$xb'>$xb</a>";if(!$fd&&!isset($_GET["import"]))$fd=query_error_line($_POST["query"],$Gi,$H,0);if($_POST["error_stops"])break;}else{if(!$_POST["only_errors"]){echo$Ai;ob_flush();flush();}$jk=microtime(true);if(JUSH=="pgsql"&&preg_match("~^$ak*+\\\\connect\\s+(\"(?:[^\"]|\"\")+\"|[^\\s\";]+)\\s*;*\\s*\$~",$H,$A)){$h=idf_unescape($A[1]);if(connection()->select_db($h)){if($f)$f->select_db($h);echo($_POST["only_errors"]?"":"<p class='message'>".lang(17).": ".h($h)." <span class='time'>(".format_time($jk).")</span>\n");continue;}}elseif(connection()->multi_query($H)&&$f&&preg_match("~^$ak*+USE\\b~i",$H))$f->query($H);do{$J=connection()->store_result();if(connection()->error){echo($_POST["only_errors"]?$Ai:""),"<p class='error'>".lang(171).(connection()->errno?" (".connection()->errno.")":"").": ".adminer()->error()."\n";$gd[]=" <a href='#sql-$xb'>$xb</a>";if(!$fd&&!isset($_GET["import"]))$fd=query_error_line($_POST["query"],$Gi,$H,driver()->errorLine($H));if($_POST["error_stops"])break
2;}else{$z=ME."sql=".url_escape(trim($H));$Yk=" <span class='time'>(".format_time($jk).")</span>".(strlen($z)<adminer()->sqlUrlLength()-100?" <a href='".h($z)."'>".lang(20)."</a>":"");$na=connection()->affected_rows;$jm=($_POST["only_errors"]?"":driver()->warnings());$km="warnings-$xb";if($jm)$Yk
.=", <a href='#$km' class='toggle'>".lang(52)."</a>";$pd="";$qd="explain-$xb";if(is_object($J)){$y=$_POST["limit"];$ah=$y;$Nc=!$_POST["only_errors"];if($Nc)echo"<form method='post'>\n";$_h=print_select_result($J,$f,[],$ah,$Nc);if(!$_POST["only_errors"]){$ah=max($J->num_rows,$ah);echo"<p class='sql-footer'>".($ah?($y&&$ah>$y?lang(172,$y):"").lang(173,$ah):""),$Yk;if($f&&preg_match("~^($ak|\\()*+SELECT\\b~i",$H)&&($pd=adminer()->explain($f,$H,$_h))!="")echo", <a href='#$qd' class='toggle'>Explain</a>";if($Nc)echo", <input type='submit' name='save' value='".lang(24)."' class='jsonly' disabled"." title='".lang(174)."'".on('click','sqlSave',lang(27)).">";$s="export-$xb";echo", <a href='#$s' class='toggle'>".lang(81)."</a><span id='$s' class='hidden'>: ".html_select("output",adminer()->dumpOutput(),$la["output"])." ".html_select("format",adminer()->dumpFormat(),$la["format"]).input_hidden("query",$H)."<input type='submit' name='export' value='".lang(81)."'".($y?"":on('click','sqlExport')).">".input_token()."</span>\n"."</form>\n";}}else{if(preg_match("~^$ak*+(CREATE|DROP|ALTER)$ak++(DATABASE|SCHEMA)\\b~i",$H)){restart_session();set_session("dbs",null);stop_session();}if(!$_POST["only_errors"])echo"<p class='message' title='".h(connection()->info)."'>".lang(175,$na)."$Yk\n";}echo($jm?"<div id='$km' class='hidden'>\n$jm</div>\n":""),($pd!=""?"<div id='$qd' class='hidden explain'>\n$pd</div>\n":"");}$jk=microtime(true);}while(connection()->next_result());}}}}}if($Wc)echo"<p class='message'>".lang(176)."\n";else{$Oe=connection()->inTransaction();driver()->rollback();if($Oe)echo"<pre><code class='jush-".JUSH."'>ROLLBACK".(JUSH=="mssql"?" TRANSACTION":"")." -- Adminer</code></pre>\n";if($_POST["only_errors"])echo"<p class='message'>".lang(177,$xb-count($gd))," <span class='time'>(".format_time($kl).")</span>\n";elseif($gd&&$xb>1)echo"<p class='error'>".lang(171).": ".implode("",$gd)."\n";}}else
echo"<p class='error'>".upload_error($I)."\n";}echo'
<form method="post" enctype="multipart/form-data" id="form"';$Ml="";if(!isset($_GET["import"]))echo
on('submit','sqlSubmit',remove_from_uri("sql|limit|error_stops|only_errors|history"),adminer()->sqlUrlLength());else
echo
on_upload_progress($Ml);echo'>
';$md="<input type='submit' value='".lang(178)."' title='Ctrl+Enter'>";if(!isset($_GET["import"])){$H=$_GET["sql"];if($_POST)$H=$_POST["query"];elseif($_GET["history"]=="all")$H=$Ae;elseif($_GET["history"]!="")$H=idx($Ae[$_GET["history"]],0);echo"<p>";textarea("query",$H,20,80,JUSH,$fd);echo($_POST?"":script("qs('textarea').focus();")),"<p>";adminer()->sqlPrintAfter();echo"$md\n",lang(179).": <input type='number' name='limit' class='size' value='".h($_POST?$_POST["limit"]:$_GET["limit"])."'>\n";}else{$ke=(extension_loaded("zlib")?"[.gz]":"");echo"<fieldset><legend>".lang(180)."</legend><div>",($Ml?input_hidden(ini_get("session.upload_progress.name"),$Ml):""),"SQL$ke: ".file_input(" name='sql_file[]' multiple","\n$md"),($Ml?" <progress class='jsonly hidden' max='1' value='0'></progress>":""),"</div></fieldset>\n";$Me=adminer()->importServerPath();if($Me)echo"<fieldset><legend>".lang(181)."</legend><div>",lang(182,"<code>".h($Me)."$ke</code>")," <input type='submit' name='webfile' value='".lang(183)."'>","</div></fieldset>\n";adminer()->importPrint();echo"<p>";}echo
checkbox("error_stops",1,($_POST?$_POST["error_stops"]:isset($_GET["import"])||$_GET["error_stops"]),lang(184))."\n",checkbox("only_errors",1,($_POST?$_POST["only_errors"]:isset($_GET["import"])||$_GET["only_errors"]),lang(185))."\n",input_token();if(!isset($_GET["import"])&&$Ae){print_fieldset("history",lang(186),$_GET["history"]!="");for($X=end($Ae);$X;$X=prev($Ae)){$w=key($Ae);list($H,$Yk,$Sc)=$X;echo'<div><a href="'.h(ME."sql=&history=$w").'" class="hover">'.lang(20)."</a>"." <span class='time' title='".@date('Y-m-d',$Yk)."'>".@date("H:i:s",$Yk)."</span>"." <code class='sql jush-".JUSH."'>".shorten_utf8(preg_replace('~\s+~',' ',ltrim(preg_replace("~^(?:$Pf).*~m",'',$H))),80,"</code>").($Sc?" <span class='time'>($Sc)</span>":"")."</div>\n";}echo"<input type='submit' name='clear' value='".lang(187)."'>\n","<a href='".h(ME."sql=&history=all")."'>".lang(188)."</a>\n","</div></fieldset>\n";}echo'</form>
';}elseif(isset($_GET["edit"])){$a=$_GET["edit"];$l=fields($a);$Z=(isset($_GET["select"])?($_POST["check"]&&count($_POST["check"])==1?where_check($_POST["check"][0],$l):""):where($_GET,$l));$Jl=(isset($_GET["select"])?$_POST["edit"]:$Z);foreach($l
as$B=>$k){if((!$Jl&&!isset($k["privileges"]["insert"]))||adminer()->fieldName($k)=="")unset($l[$B]);}if($_POST&&!$j&&!isset($_GET["select"])){$_=relative_uri((string)$_POST["referer"]);if($_POST["insert"])$_=($Jl?null:relative_uri());elseif(!preg_match('~^.+&select=.+$~',$_))$_=ME."select=".url_escape($a);$v=indexes($a);$Dl=unique_array($_GET["where"],$v);$Ki="\nWHERE $Z";if(isset($_POST["delete"]))queries_redirect($_,lang(189),driver()->delete($a,$Ki,$Dl?0:1));else{$P=[];foreach($l
as$B=>$k){$X=process_input($k);if($X!==false&&$X!==null)$P[idf_escape($B)]=$X;}if($Jl){if(!$P)redirect($_);queries_redirect($_,lang(190),driver()->update($a,$P,$Ki,$Dl?0:1));if(is_ajax()){page_headers();page_messages($j);exit;}}else{$J=driver()->insert($a,$P);$Ef=($J?last_id($J):0);queries_redirect($_,lang(191,($Ef?" $Ef":"")),$J);}}}$L=null;$I="";$Yk="";if($Z){$N=[];$Aj=["*"];foreach($l
as$B=>$k){if(isset($k["privileges"]["select"])){$Ba=($_POST["clone"]&&$k["auto_increment"]?"''":convert_field($k));$d=($Ba?"$Ba AS ":"").idf_escape($B);$N[]=$d;if($Ba)$Aj[]=$d;}}$L=[];if(!support("table")){$N=["*"];$Aj=$N;}if($N){$jk=microtime(true);$J=driver()->select($a,$N,[$Z],$N,[],(isset($_GET["select"])?2:1));$I=str_replace("SELECT ".implode(", ",$N),"SELECT ".implode(", ",$Aj),driver()->query);$Yk=format_time($jk);if(!$J)$j=adminer()->error();else{$L=$J->fetch_assoc();if(!$L)$L=false;}if(isset($_GET["select"])&&(!$L||$J->fetch_assoc()))$L=null;}}if(!$l&&driver()->primary!=""){if(!$Z){$J=driver()->select($a,["*"],[],["*"]);$L=($J?$J->fetch_assoc():false);if(!$L)$L=[driver()->primary=>""];}if($L){foreach($L
as$w=>$X){if(!$Z)$L[$w]=null;$l[$w]=["field"=>$w,"null"=>($w!=driver()->primary),"auto_increment"=>($w==driver()->primary)];}}}if($_POST["save"]){$ri=[];foreach((array)$_POST["fields"]as$w=>$X)$ri[bracket_escape($w,true)]=$X;$L=$ri+($L?$L:[]);}edit_form($a,$l,$L,$Jl,$j,$I,$Yk);}elseif(isset($_GET["create"])){function
referencable_primary($Cj){$K=[];foreach(table_status('',true)as$Ek=>$S){if($Ek!=$Cj&&!$S["dependent"]&&fk_support($S)){foreach(fields($Ek)as$k){if($k["primary"]){if($K[$Ek]){unset($K[$Ek]);break;}$K[$Ek]=$k;}}}}return$K;}$a=$_GET["create"];$Wh=driver()->partitionBy;$ai=($Wh&&$a!=""?driver()->partitionsInfo($a):[]);$Ti=referencable_primary($a);$Qd=[];foreach($Ti
as$Ek=>$k)$Qd[str_replace("`","``",$Ek)."`".str_replace("`","``",$k["field"])]=$Ek;$Ch=[];$T=[];$Xg=false;if($a!=""){$Ch=fields($a);$T=table_status1($a);$Xg=(count($T)<2);}$va=($a==""||driver()->supportsAlterTable($T));$L=$_POST;$L["fields"]=(array)$L["fields"];if($L["auto_increment_col"])$L["fields"][$L["auto_increment_col"]]["auto_increment"]=true;if($_POST&&!$j)save_settings(["comments"=>$_POST["comments"],"defaults"=>$_POST["defaults"]]);if($_POST&&!process_fields($L["fields"])&&!$j){if($_POST["drop"])queries_redirect(substr(ME,0,-1),lang(192),drop_tables([$a]));else{$l=[];$sa=[];$Ql=false;$Od=[];$Bh=reset($Ch);$pa=" FIRST";foreach($L["fields"]as$k){$n=$Qd[$k["type"]];$xl=($n!==null?$Ti[$n]:$k);if($k["field"]!=""){if(!$k["generated"])$k["default"]=null;$k["default_sql"]=($k["generated"]=="DEFAULT SQL");$Ei=process_field($k,$xl);$sa[]=[$k["orig"],$Ei,$pa];if(!$Bh||$Ei!==process_field($Bh,$Bh)){$l[]=[$k["orig"],$Ei,$pa];if($k["orig"]!=""||$pa||(JUSH=="sqlite"&&$k["comment"]!=""))$Ql=true;}if($n!==null)$Od[idf_escape($k["field"])]=($a!=""&&JUSH!="sqlite"?"ADD":" ").format_foreign_key(['table'=>$Qd[$k["type"]],'source'=>[$k["field"]],'target'=>[$xl["field"]],'on_delete'=>$k["on_delete"],],object_name("FOREIGN",trim($L["name"]),[$k["field"]]));$pa=" AFTER ".idf_escape($k["field"]);}elseif($k["orig"]!=""){$Ql=true;$l[]=[$k["orig"]];}if($k["orig"]!=""){$Bh=next($Ch);if(!$Bh)$pa="";}}$Yh=[];if(in_array($L["partition_by"],$Wh)){foreach($L
as$w=>$X){if(preg_match('~^partition~',$w))$Yh[$w]=$X;}foreach($Yh["partition_names"]as$w=>$B){if($B==""){unset($Yh["partition_names"][$w]);unset($Yh["partition_values"][$w]);}}$Yh["partition_names"]=array_values($Yh["partition_names"]);$Yh["partition_values"]=array_values($Yh["partition_values"]);if($Yh==$ai)$Yh=[];}elseif(preg_match("~partitioned~",$T["Create_options"]))$Yh=null;$pg=lang(193);if($a==""){cookie("adminer_engine",$L["Engine"]);$pg=lang(194);}$B=trim($L["name"]);$_=ME.(support("table")?"table=":"select=").url_escape($B);$yb=($L["Comment"]!=$T["Comment"]?$L["Comment"]:null);$Zc=($L["Engine"]&&$L["Engine"]!=$T["Engine"]?$L["Engine"]:"");$J=alter_table($a,$B,(JUSH=="sqlite"&&($Ql||$Od||$yb!==null||$Zc)?$sa:$l),$Od,$yb,$Zc,($L["Collation"]&&$L["Collation"]!=$T["Collation"]?$L["Collation"]:""),($L["Auto_increment"]!=""?number($L["Auto_increment"]):""),$Yh);if($J&&!Queries::$queries&&$a!=""&&!$l&&!$Od)redirect($_);queries_redirect($_,$pg,$J);}}$lk=($a!=""?"alter":"create");page_header(($a!=""?lang(50):lang(82)),$j,["table"=>$a],h($a),$Xg,doc_link(['sqlite'=>"lang_{$lk}table.html",]));if(!$_POST){$_l=driver()->types();$L=["Engine"=>$_COOKIE["adminer_engine"],"fields"=>[["field"=>"","type"=>(isset($_l["int"])?"int":(isset($_l["integer"])?"integer":"")),"on_update"=>""]],"partition_names"=>[""],];if($a!=""){$L=$T;$L["name"]=$a;$L["fields"]=[];if(!$_GET["auto_increment"])$L["Auto_increment"]="";foreach($Ch
as$k){if($k["generated"])$k["default"]=ltrim($k["default"]);$k["generated"]=$k["generated"]?:(isset($k["default"])?($k["default_sql"]?"DEFAULT SQL":"DEFAULT"):"");$L["fields"][]=$k;}if($Wh){$L+=$ai;$L["partition_names"][]="";$L["partition_values"][]="";}}}$ub=flat_collations();$ad=driver()->engines();foreach($ad
as$Zc){if(!strcasecmp($Zc,$L["Engine"])){$L["Engine"]=$Zc;break;}}$ag=max_input_vars(13,20);if($ag){$ye=(count($L["fields"])>$ag?"":" hidden");echo"<p".($ye?" id='max-fields' data-columns='$ag'":"")." class='error$ye'>".max_input_vars_error()."\n";}echo'
<form method="post" id="form">
<p>
';if(support("columns")||$a==""){echo
lang(195).": <input name='name'".($a==""&&!$_POST?" autofocus":"")." data-maxlength='64' value='".h($L["name"])."' autocapitalize='off'>\n",(!$va?h($T["Engine"])."\n":($ad?html_select("Engine",[""=>"(".lang(196).")"]+$ad,$L["Engine"],on('change','helpClose').on_help_value())."\n":""));if($ub)echo"<datalist id='collations'>".optionlist($ub)."</datalist>\n",(preg_match("~sqlite|mssql~",JUSH)?"":"<input list='collations' name='Collation' value='".h($L["Collation"])."' placeholder='(".lang(123).")'>\n");echo"<input type='submit' value='".lang(24)."'>\n";}if(support("columns")&&$va){echo"<div class='scrollable'>\n","<table id='edit-fields' class='nowrap'>\n";edit_fields($L["fields"],$ub,"TABLE",$Qd);echo"</table>\n",script("editFields();"),"</div>\n<p>\n",lang(57).": <input type='number' name='Auto_increment' class='size' value='".h($L["Auto_increment"])."'>\n",checkbox("defaults",1,($_POST?$_POST["defaults"]:get_setting("defaults")),lang(197),on('click','columnShowClick',6),"jsonly");$_b=($_POST?$_POST["comments"]:get_setting("comments"));if(support("comment")){echo
checkbox("comments",1,$_b,lang(56),on('click','editingCommentsClick',true),"jsonly").' ';$b=" name='Comment' data-maxlength='".(min_version(5.5)?2048:60)."'".($_b?"":" class='hidden'");echo
adminer()->commentInput('TABLE',$b,$L["Comment"]);}echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';}echo'
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(145),'\'',confirm(lang(198,$a)),'>
';if($Wh&&(JUSH=='sql'||$a=="")){$Xh=preg_match('~RANGE|LIST~',$L["partition_by"]);print_fieldset("partition",lang(199),$L["partition_by"]);echo"<p>".html_select("partition_by",array_merge([""],$Wh),$L["partition_by"],on('change','partitionByChange').on_help_value('.','PARTITION BY $&'))."\n","(<input name='partition' value='".h($L["partition"])."'>)\n",lang(200).": <input type='number' name='partitions' class='size".($Xh||!$L["partition_by"]?" hidden":"")."' value='".h($L["partitions"])."'>\n","<table id='partition-table'".($Xh?"":" class='hidden'").">\n","<thead><tr><th>".lang(201)."<th>".lang(202)."<tbody>\n";foreach($L["partition_names"]as$w=>$X)echo'<tr>','<td><input name="partition_names[]" value="'.h($X).'" autocapitalize="off"'.($w==count($L["partition_names"])-1?on('input','partitionNameChange'):'').'>','<td><input name="partition_values[]" value="'.h(idx($L["partition_values"],$w)).'">';echo"</table>\n</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["indexes"])){$a=$_GET["indexes"];$Te=["PRIMARY","UNIQUE","INDEX"];$T=table_status1($a,true);$Re=driver()->indexAlgorithms($T);if(preg_match('~MyISAM|M?aria'.(min_version(5.6,'10.0.5')?'|InnoDB':'').'~i',$T["Engine"]))$Te[]="FULLTEXT";if(preg_match('~MyISAM|M?aria'.(min_version(5.7,'10.2.2')?'|InnoDB':'').'~i',$T["Engine"]))$Te[]="SPATIAL";if(min_version('',11.7)&&preg_match('~MyISAM|InnoDB~i',$T["Engine"]))$Te[]="VECTOR";$v=indexes($a);$l=fields($a);$zi=[];if(JUSH=="mongo"){$zi=$v["_id_"];unset($Te[0]);unset($v["_id_"]);}$L=$_POST;if($L)save_settings(["index_options"=>$L["options"]]);if($_POST&&!$j&&!$_POST["add"]&&!$_POST["drop_col"]){$ua=[];foreach($L["indexes"]as$u){$B=$u["name"];if(in_array($u["type"],$Te)){$e=[];$Lf=[];$pc=[];$oh=[];$Se=(support("partial_indexes")?$u["partial"]:"");$Qe=(in_array($u["algorithm"],$Re)?$u["algorithm"]:"");$P=[];ksort($u["columns"]);foreach($u["columns"]as$w=>$d){if($d!=""){$x=idx($u["lengths"],$w);$nc=idx($u["descs"],$w);$nh=idx($u["opclasses"],$w);$P[]=($l[$d]?idf_escape($d):$d).($x?"(".(+$x).")":"").($nh!=""?" ".idf_escape($nh):"").($nc?" DESC":"");$e[]=$d;$Lf[]=($x?:null);$pc[]=$nc;$oh[]="$nh";}}$nd=$v[$B];if($nd){ksort($nd["columns"]);ksort($nd["lengths"]);ksort($nd["descs"]);if($u["type"]==$nd["type"]&&array_values($nd["columns"])===$e&&(!$nd["lengths"]||array_values($nd["lengths"])===$Lf)&&array_values($nd["descs"])===$pc&&(!$nd["opclasses"]||array_values($nd["opclasses"])===$oh)&&$nd["partial"]==$Se&&(!$Re||$nd["algorithm"]==$Qe)&&!$nd["invalid"]){unset($v[$B]);continue;}}if($e)$ua[]=[$u["type"],$B,$P,$Qe,$Se];}}foreach($v
as$B=>$nd)$ua[]=[$nd["type"],$B,"DROP"];if(!$ua)redirect(ME."table=".url_escape($a));queries_redirect(ME."table=".url_escape($a),lang(203),alter_indexes($a,$ua));}page_header(lang(151),$j,["table"=>$a],h($a),false,doc_link(['sqlite'=>"lang_createindex.html",]));$Cd=array_keys($l);if($_POST["add"]){foreach($L["indexes"]as$w=>$u){if($u["columns"][count($u["columns"])]!="")$L["indexes"][$w]["columns"][]="";}$u=end($L["indexes"]);if($u["type"]||array_filter($u["columns"],'strlen'))$L["indexes"][]=["columns"=>[1=>""]];}if(!$L){foreach($v
as$w=>$u){$v[$w]["name"]=$w;$v[$w]["columns"][]="";}$v[]=["columns"=>[1=>""]];$L["indexes"]=$v;}$Lf=(JUSH=="sql"||JUSH=="mssql");$oh=driver()->indexOpclasses();$Rj=($_POST?$_POST["options"]:get_setting("index_options"));$Mg=[];foreach($Te
as$V)$Mg[$V]=str_replace("{table}",$a,adminer()->namePattern($V));echo'
<form method="post">
<div class="scrollable">
<table class="nowrap odds">
<thead><tr>
<th id="label-type">',lang(204);$Ke=" class='idxopts".($Rj?"":" hidden")."'";if($Re)echo"<th id='label-algorithm'$Ke>".lang(205).'';echo'<th><input type="submit" hidden>',lang(206).($Lf?"<span$Ke> (".lang(207).")</span>":"");if($Lf||support("descidx"))echo
checkbox("options",1,$Rj,lang(129),on('click','indexOptionsShow'),"jsonly")."\n";echo'<th id="label-name">',lang(208);if(support("partial_indexes"))echo"<th id='label-condition'$Ke>".lang(209);echo'<td><noscript>',icon("plus","add[0]","+",lang(130)),'</noscript>
<tbody>
';if($zi){echo"<tr><td>PRIMARY<td>";foreach($zi["columns"]as$w=>$d)echo
select_input(" disabled",array_combine($Cd,$Cd),$d),"<label><input disabled type='checkbox'>".lang(64)."</label> ";echo"<td><td>\n";}$pf=1;foreach($L["indexes"]as$u){if(!$_POST["drop_col"]||$pf!=key($_POST["drop_col"])){echo"<tr><td>".html_select("indexes[$pf][type]",[-1=>""]+$Te,$u["type"],on('change','indexesChangeType',$Mg),"label-type");if($Re)echo"<td$Ke>".html_select("indexes[$pf][algorithm]",array_merge([""],$Re),$u['algorithm'],"","label-algorithm");echo"<td>";ksort($u["columns"]);$r=1;foreach($u["columns"]as$w=>$d){echo"<span>".select_input(" name='indexes[$pf][columns][$r]' title='".lang(54)."'".on('change','indexesChangeColumn',$Mg),($l&&($d==""||$l[$d])?array_combine($Cd,$Cd):[]),$d)," <span$Ke>",($Lf?"<input type='number' name='indexes[$pf][lengths][$r]' class='size' value='".h(idx($u["lengths"],$w))."' title='".lang(128)."'>":"");if($oh){$nh=idx($u["opclasses"],$w);echo
html_select("indexes[$pf][opclasses][$r]",[""=>"(".lang(210).")"]+array_combine($oh,$oh)+($nh!=""?[$nh=>$nh]:[]),$nh),'';}echo(support("descidx")?checkbox("indexes[$pf][descs][$r]",1,idx($u["descs"],$w),lang(64)):""),"<br>","</span></span>";$r++;}echo"<td><input name='indexes[$pf][name]' value='".h($u["name"])."' autocapitalize='off' aria-labelledby='label-name'>\n";if(support("partial_indexes"))echo"<td$Ke><input name='indexes[$pf][partial]' value='".h($u["partial"])."' autocapitalize='off' aria-labelledby='label-condition'>\n";echo"<td>".icon("cross","drop_col[$pf]","x",lang(132),on('click','editingRemoveRow','indexes$1[type]')),(idx($v[$u["name"]],"invalid")?" <span class='error'>INVALID</span>":""),"\n";}$pf++;}echo'</table>
</div>
<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if(support("concurrent_indexes"))echo
checkbox("concurrently",1,$_POST["concurrently"],"concurrently").''."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["database"])){$L=$_POST;if($_POST&&!$j&&!$_POST["add"]){$B=trim($L["name"]);if($_POST["drop"]){$_GET["db"]="";queries_redirect(remove_from_uri("db|database"),lang(211),drop_databases([DB]));}elseif($B!==DB){if(DB!=""){$_GET["db"]=$B;queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($B),lang(212),rename_database($B,(string)$L["collation"]));}else{$g=explode("\n",str_replace("\r","",$B));$sk=true;$Cf="";foreach($g
as$h){if(count($g)==1||$h!=""){if(!create_database($h,(string)$L["collation"]))$sk=false;$Cf=$h;}}restart_session();set_session("dbs",null);queries_redirect(preg_replace('~&db=[^&]*~','',ME)."db=".url_escape($Cf),lang(213),$sk);}}else{if(!$L["collation"])redirect(substr(ME,0,-1));query_redirect("ALTER DATABASE ".idf_escape($B).(preg_match('~^[a-z0-9_]+$~i',$L["collation"])?" COLLATE $L[collation]":""),substr(ME,0,-1),lang(214));}}$lk=(DB!=""?"alter":"create");page_header(DB!=""?lang(72):lang(136),$j,[],h(DB),false,doc_link([]));$ub=collations();$B=DB;if($_POST)$B=$L["name"];elseif(DB!="")$L["collation"]=db_collation(DB,$ub);elseif(JUSH=="sql"){foreach(get_vals("SHOW GRANTS")as$de){if(preg_match('~ ON (`(([^\\\\`]|``|\\\\.)*)%`\.\*)?~',$de,$A)&&$A[1]){$B=stripcslashes(idf_unescape("`$A[2]`"));break;}}}echo'
<form method="post">
<p>
',($_POST["add"]||strpos($B,"\n")?"<textarea autofocus name='name' rows='10' cols='40'>\n".h($B).'</textarea><br>':'<input name="name" autofocus value="'.h($B).'" data-maxlength="64" autocapitalize="off">')."\n",($ub?"<datalist id='collations'>".optionlist(flat_collations())."</datalist>"."<input list='collations' name='collation' value='".h($L["collation"])."' placeholder='(".lang(123).")'>".'':"")."\n",'<input type=\'submit\' value=\'',lang(24),'\'>
';if(DB!="")echo"<input type='submit' name='drop' value='".lang(145)."'".confirm(lang(198,DB)).">\n";elseif(!$_POST["add"]&&$_GET["db"]=="")echo
icon("plus","add[0]","+",lang(130))."\n";echo
input_token(),'</form>
';}elseif(isset($_GET["foreign"])){$a=$_GET["foreign"];$B=$_GET["name"];$L=$_POST;if($_POST&&!$j&&!$_POST["add"]&&!$_POST["change"]&&!$_POST["change-js"]){if(!$_POST["drop"]){$L["source"]=array_filter($L["source"],'strlen');ksort($L["source"]);$Pk=[];foreach($L["source"]as$w=>$X)$Pk[$w]=$L["target"][$w];$L["target"]=$Pk;}$Ra=false;if(JUSH=="sqlite")$J=recreate_table($a,$a,[],[],[" $B"=>($L["drop"]?"":" ".format_foreign_key($L))]);else{$Eb=$L["constraint"];$ua="ALTER TABLE ".table($a);$Gc="$ua DROP ".(JUSH=="sql"?"FOREIGN KEY ":"CONSTRAINT ").idf_escape($B?:'');if($L["drop"])$J=queries($Gc);else{$ha=" ADD".format_foreign_key($L,$Eb);if($B=="")$J=queries($ua.$ha);elseif(JUSH=="pgsql"||(JUSH=="sql"&&$Eb!=$B))$J=queries("$Gc,$ha");else{$Ra=support("transaction_ddl")&&driver()->begin();$J=($Ra||idx(foreign_keys($a),$B)?queries($Gc):true)&&queries($ua.$ha)&&(!$Ra||driver()->commit());}}}queries_redirect(ME."table=".url_escape($a),($L["drop"]?lang(215):($B!=""?lang(216):lang(217))),$J);if($Ra)driver()->rollback();if(!$L["drop"])$j=lang(218);}$Xg=false;if(!$_POST&&$B!=""){$Qd=foreign_keys($a);$L=idx($Qd,$B,[]);$Xg=!$L;}$Lg=str_replace("{table}",$a,adminer()->namePattern("FOREIGN"));$Og="^".str_replace('\{columns\}','.*',preg_quote($Lg))."$";page_header(($B!=""?lang(219):lang(156)),$j,["table"=>$a],h($B!=""?$B:$a),$Xg,'');if($_POST){ksort($L["source"]);if($_POST["change"]||$_POST["change-js"])$L["target"]=[];else$L["source"][]="";}elseif($B!=""){$L["source"][]="";$L["constraint"]=$B;}else{$L["table"]=$a;$L["source"]=[""];$L["constraint"]=str_replace("{columns}","",$Lg);}echo'
<form method="post">
';$Yj=array_keys(fields($a));if($L["db"]!="")connection()->select_db($L["db"]);$Dh=null;if($L["ns"]!=""){$Dh=get_schema();set_schema($L["ns"]);}$Si=array_keys(array_filter(table_status('',true),function(array$T){return!$T["dependent"]&&fk_support($T);}));$Pk=array_keys(fields(in_array($L["table"],$Si)?$L["table"]:reset($Si)));$b=on('change','foreignChange');echo"<p><label>".lang(220).": ".html_select("table",$Si,$L["table"],$b)."</label>\n";if(JUSH!="sqlite"){$Bj=($L["db"]!=""?$L["db"]:DB);$ec=[];foreach(adminer()->databases()as$h){if(!driver()->isSystem($h)||$h==$Bj||$h==DB)$ec[]=$h;}echo"<label>".lang(88).": ".html_select("db",$ec,$Bj,$b)."</label>";}if($L["db"]!="")connection()->select_db(DB);echo
input_hidden("change-js"),'<noscript><p><input type=\'submit\' name=\'change\' value=\'',lang(221),'\'></noscript>
<table',on('change','foreignName',$Og,$Lg),'>
<thead><tr><th id="label-source">',lang(153),'<th id="label-target">',lang(154),'<tbody>
';$pf=0;foreach($L["source"]as$w=>$X){echo"<tr>","<td>".html_select("source[".(+$w)."]",[-1=>""]+$Yj,$X,($pf==count($L["source"])-1?on('change','foreignAddRow'):""),"label-source"),"<td>".html_select("target[".(+$w)."]",$Pk,idx($L["target"],$w),"","label-target");$pf++;}echo'</table>
<p>
<label>',lang(125),': ',html_select("on_delete",[-1=>""]+explode("|",driver()->onActions),$L["on_delete"]),'</label>
<label>',lang(124),': ',html_select("on_update",[-1=>""]+explode("|",driver()->onActions),$L["on_update"]),'</label>
',(support("deferrable")?html_select("deferrable",['NOT DEFERRABLE','DEFERRABLE','DEFERRABLE INITIALLY DEFERRED'],$L["deferrable"]):''),'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
<noscript><p><input type=\'submit\' name=\'add\' value=\'',lang(222),'\'></noscript>
';if($B!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(145),'\'',confirm(lang(198,$B)),'>
';if(JUSH!="sqlite"){print_fieldset("options",lang(129),$L["constraint"]!=$B&&!preg_match("($Og)",$L["constraint"]));echo"<label>".lang(208).": <input name='constraint' value='".h($L["constraint"])."' autocapitalize='off'></label>\n","</div></fieldset>\n";}echo
input_token(),'</form>
';}elseif(isset($_GET["view"])){$a=$_GET["view"];$L=$_POST;$Eh="VIEW";if(JUSH=="pgsql"&&$a!=""){$Q=table_status1($a);$Eh=strtoupper($Q["Engine"]);}if($_POST&&!$j){$B=trim($L["name"]);$Ba=" AS\n$L[select]";$_=ME."table=".url_escape($B);$pg=lang(223);$V=($_POST["materialized"]?"MATERIALIZED VIEW":"VIEW");if(!$_POST["drop"]&&$a==$B&&JUSH!="sqlite"&&$V=="VIEW"&&$Eh=="VIEW")query_redirect((JUSH=="mssql"?"ALTER":"CREATE OR REPLACE")." VIEW ".table($B).$Ba,$_,$pg);else{$Tk="adminer_".uniqid();drop_create("DROP $Eh ".table($a),"CREATE $V ".table($B).$Ba,"DROP $V ".table($B),"CREATE $V ".table($Tk).$Ba,"DROP $V ".table($Tk),($_POST["drop"]?substr(ME,0,-1):$_),lang(224),$pg,lang(225),$a,$B);}}$Xg=false;if(!$_POST&&$a!=""){$L=view($a);$Xg=!$L["select"];$L["name"]=$a;$L["materialized"]=($Eh!="VIEW");if(!$j)$j=adminer()->error();}page_header(($a!=""?lang(49):lang(83)),$j,["table"=>$a],h($a),$Xg,doc_link(['sqlite'=>"lang_createview.html",]));echo'
<form method="post">
<p>',lang(208),': <input name="name" value="',h($L["name"]),'" data-maxlength="64" autocapitalize="off">
',(support("materializedview")?" ".checkbox("materialized",1,$L["materialized"],lang(147)):""),'<p>';textarea("select",$L["select"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($a!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(145),'\'',confirm(lang(198,$a)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["check"])){$a=$_GET["check"];$B="$_GET[name]";$L=$_POST;if($L&&!$j){$_=ME."table=".url_escape($a);$sg=lang(226);$qg=lang(227);$rg=lang(228);if(JUSH=="sqlite"&&!(min_version(3.53)&&($B==""||idx(driver()->checkConstraints($a),$B)!=$B))){$ha=($L["drop"]?"":($L["name"]!=""?"CONSTRAINT ".idf_escape($L["name"])." ":"")."CHECK ($L[clause])");queries_redirect($_,($L["drop"]?$sg:($B!=""?$qg:$rg)),recreate_table($a,$a,[],[],[],"",[],"$B",$ha));}else{$ua="ALTER TABLE ".table($a);$hb=" CHECK ($L[clause])";$Tk="adminer_".uniqid();drop_create("$ua DROP CONSTRAINT ".idf_escape($B),"$ua ADD".($L["name"]!=""?" CONSTRAINT ".idf_escape($L["name"]):"").$hb,"$ua DROP CONSTRAINT ".idf_escape($L["name"]),"$ua ADD CONSTRAINT ".idf_escape($Tk).$hb,"$ua DROP CONSTRAINT ".idf_escape($Tk),$_,$sg,$qg,$rg,$B,$L["name"]);}}$Xg=false;if(!$L){$kb=driver()->checkConstraints($a);$Xg=($B!=""&&!$kb[$B]);$L=["name"=>($B==""?object_name("CHECK",$a,[]):($kb[$B]!=$B?$B:"")),"clause"=>$kb[$B]];}page_header(($B!=""?lang(229):lang(158)),$j,["table"=>$a],h($B!=""?$B:$a),$Xg,doc_link(['sqlite'=>"lang_createtable.html#check_constraints",]));echo'
<form method="post">
<p><label>',lang(208),': <input name="name" value="',h($L["name"]),'" data-maxlength="64" autocapitalize="off"></label>
<p>';textarea("clause",$L["clause"]);echo'<p><input type=\'submit\' value=\'',lang(24),'\'>
';if($B!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(145),'\'',confirm(lang(198,$B)),'>
';echo
input_token(),'</form>
';}elseif(isset($_GET["trigger"])){$a=$_GET["trigger"];$B="$_GET[name]";$tl=trigger_options();$L=trigger($B,$a);$Xg=($B!=""&&!$L);$Lg=str_replace("{table}",$a,adminer()->namePattern("TRIGGER"));$L+=["Trigger"=>strtr($Lg,["{timing}"=>"b","{event}"=>"i","{columns}"=>"","{type}"=>"row"])];if($_POST){if(!$j&&in_array($_POST["Timing"],$tl["Timing"])&&in_array($_POST["Event"],$tl["Event"])&&in_array($_POST["Type"],$tl["Type"])){$kh=" ON ".table($a);$Gc="DROP TRIGGER ".idf_escape($B).(JUSH=="pgsql"?$kh:"");$_=ME."table=".url_escape($a);if($_POST["drop"])query_redirect($Gc,$_,lang(230));else{if($B!="")queries($Gc);queries_redirect($_,($B!=""?lang(231):lang(232)),queries(create_trigger($kh,$_POST)));if($B!="")queries(create_trigger($kh,$L+["Type"=>reset($tl["Type"])]));}}$L=$_POST;}page_header(($B!=""?lang(233):lang(161)),$j,["table"=>$a],h($B!=""?$B:$a),$Xg,doc_link(['sqlite'=>"lang_createtrigger.html",]));$Og=strtr(preg_quote($Lg),['\{timing\}'=>'[abi]','\{event\}'=>'[iud]*','\{columns\}'=>'.*','\{type\}'=>'(row|statement)']);$rl=on('change','triggerChange',"^$Og$",$Lg);$dh=on('input','triggerChange',"^$Og$",$Lg);echo'
<form method="post" id="form">
<table class="layout">
<tr><th>',lang(234),'<td>',html_select("Timing",$tl["Timing"],$L["Timing"],$rl),'<tr><th>',lang(235),'<td>',html_select("Event",$tl["Event"],$L["Event"],$rl),(in_array("UPDATE OF",$tl["Event"])?" <input name='Of' value='".h($L["Of"])."' class='hidden'$dh>":""),'<tr><th>',lang(55),'<td>',html_select("Type",$tl["Type"],$L["Type"],$rl),'<tr><th>',lang(208),'<td><input name="Trigger" value="',h($L["Trigger"]),'" data-maxlength="64" autocapitalize="off">
</table>
',script("fire(qs('#form')['Timing'], 'change');"),'<p>';textarea("Statement",$L["Statement"]);echo'<p>
<input type=\'submit\' value=\'',lang(24),'\'>
';if($B!="")echo'<input type=\'submit\' name=\'drop\' value=\'',lang(145),'\'',confirm(lang(198,$B)),'>
';echo
input_token(),'</form>
';}elseif($_GET["select"]!=""){$a=$_GET["select"];$T=table_status1($a);$v=indexes($a);$l=fields($a);$Qd=column_foreign_keys($a);$ih=$T["Oid"];$hj=[];$e=[];$uj=[];$wh=[];$Wk=null;foreach($l
as$w=>$k){$B=adminer()->fieldName($k);$Ng=html_entity_decode(strip_tags($B),ENT_QUOTES);if(isset($k["privileges"]["select"])&&$B!=""){$e[$w]=$Ng;if(is_shortable($k))$Wk=adminer()->selectLengthProcess();}if(isset($k["privileges"]["where"])&&$B!="")$uj[$w]=$Ng;if(isset($k["privileges"]["order"])&&$B!="")$wh[$w]=$Ng;$hj+=$k["privileges"];}list($N,$q)=adminer()->selectColumnsProcess($e,$v);$N=array_unique($N);$q=array_unique($q);$kf=count($q)<count($N);$Z=adminer()->selectSearchProcess($l,$v,$T);$D=adminer()->selectOrderProcess($l,$v);if($kf){$D=array_values(array_filter($D,function($X)use($N){return
in_array(preg_replace('~ DESC( NULLS LAST)?$~','',$X),$N);}));}$y=adminer()->selectLimitProcess();if($_GET["val"]&&is_ajax()){header("Content-Type: text/plain; charset=utf-8");foreach($_GET["val"]as$El=>$L){$Ba=convert_field($l[key($L)]);$N=[$Ba?:idf_escape(key($L))];$Z[]=where_check(bracket_escape($El,true),$l);$K=driver()->select($a,$N,$Z,$N);if($K)echo
first($K->fetch_row());}exit;}$zi=$Gl=[];foreach($v
as$u){if($u["type"]=="PRIMARY"){$zi=array_flip($u["columns"]);$Gl=($N?$zi:[]);foreach($Gl
as$w=>$X){if(in_array(idf_escape($w),$N))unset($Gl[$w]);}break;}}if($ih&&!$zi){$zi=$Gl=[$ih=>0];$v[]=["type"=>"PRIMARY","columns"=>[$ih]];}if($_POST&&!$j){$mm=$Z;if(!$_POST["all"]&&is_array($_POST["check"])){$kb=[];foreach($_POST["check"]as$hb)$kb[]=where_check($hb,$l);$mm[]="((".implode(") OR (",$kb)."))";}$om=$mm;$mm=($mm?"\nWHERE ".implode(" AND ",$mm):"");if($_POST["export"]){save_settings(["output"=>$_POST["output"],"format"=>$_POST["format"]],"adminer_import");dump_headers($a);adminer()->dumpTable($a,"");$_j=($N?:["*"]);$Kb=convert_fields($e,$l,$N);if($Kb)$_j[]=substr($Kb,2);$I="";if(is_array($_POST["check"])&&!$zi){$Wd=implode(", ",$_j)."\nFROM ".table($a);$ge=($q&&$kf?"\nGROUP BY ".implode(", ",$q):"").($D?"\nORDER BY ".implode(", ",$D):"");$Bl=[];foreach($_POST["check"]as$X)$Bl[]="(SELECT".limit($Wd,"\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$l).$ge,1).")";$I=implode(" UNION ALL ",$Bl);}adminer()->dumpData($a,"table",$I,$_j,$om,($kf?$q:[]),$D);adminer()->dumpFooter();exit;}if(!adminer()->selectEmailProcess($Z,$Qd)){if($_POST["save"]||$_POST["delete"]){$J=true;$na=0;$Ra=false;$P=[];if(!$_POST["delete"]){foreach($l
as$B=>$X){$t=bracket_escape($B);if(isset($_POST["fields"][$t])||$_FILES["fields-$t"]){$X=process_input($l[$B]);if($X!==null&&($_POST["clone"]||$X!==false))$P[idf_escape($B)]=($X!==false?$X:idf_escape($B));}}}if($_POST["delete"]||$P){$I=($_POST["clone"]?"INTO ".table($a)." (".implode(", ",array_keys($P)).")\nSELECT ".implode(", ",$P)."\nFROM ".table($a):"");if($_POST["all"]||($zi&&is_array($_POST["check"]))||$kf){$J=($_POST["delete"]?driver()->delete($a,$mm):($_POST["clone"]?queries("INSERT $I$mm".driver()->insertReturning($a)):driver()->update($a,$P,$mm)));$na=connection()->affected_rows;if(is_object($J))$na+=$J->num_rows;}else{$Ra=count((array)$_POST["check"])>1&&driver()->begin();foreach((array)$_POST["check"]as$X){$lm="\nWHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check($X,$l);$J=($_POST["delete"]?driver()->delete($a,$lm,1):($_POST["clone"]?queries("INSERT".limit1($a,$I,$lm)):driver()->update($a,$P,$lm,1)));if(!$J)break;$na+=connection()->affected_rows;}if($Ra&&$J&&!driver()->commit())$J=false;}}$pg=lang(170,$na);if($_POST["clone"]&&$J&&$na==1){$Ef=last_id($J);if($Ef)$pg=lang(191," $Ef");}queries_redirect(remove_from_uri($_POST["all"]&&$_POST["delete"]?"page|next":""),$pg,$J);if($Ra)driver()->rollback();if(!$_POST["delete"]){$ri=(array)$_POST["fields"];edit_form($a,array_intersect_key($l,$ri),$ri,!$_POST["clone"],$j);page_footer();exit;}}elseif(!$_POST["import"]){$J=true;$na=0;$Ra=count((array)$_POST["val"])>1&&driver()->begin();foreach((array)$_POST["val"]as$El=>$L){$P=[];foreach($L
as$w=>$X){$w=bracket_escape($w,true);$P[idf_escape($w)]=(preg_match('~char|text|string~',$l[$w]["type"])||$X!=""?adminer()->processInput($l[$w],$X):"NULL");}$J=driver()->update($a,$P," WHERE ".($Z?implode(" AND ",$Z)." AND ":"").where_check(bracket_escape($El,true),$l),($kf||$zi?0:1)," ");if(!$J)break;$na+=connection()->affected_rows;}if($Ra)$J=$J&&driver()->commit();queries_redirect(remove_from_uri(),lang(170,$na),$J);if($Ra)driver()->rollback();}else{save_settings(["format"=>$_POST["separator"]],"adminer_import");$Dd=get_file("csv_file",true);if(!is_string($Dd))$j=upload_error($Dd);elseif(!preg_match('~~u',$Dd))$j=lang(236);else{$vb=array_keys($l);$Ej=($_POST["separator"]=="csv"?",":($_POST["separator"]=="tsv"?"\t":";"));$Tb=parse_csv($Dd,$Ej);$na=count($Tb);driver()->begin();$M=[];foreach($Tb
as$w=>$bm){if(!$w&&(driver()->primary!=""||!array_diff($bm,$vb))){$vb=$bm;$na--;}else{$P=[];foreach($bm
as$r=>$c){$k=idx($l,$vb[$r],["null"=>true]);$P[idf_escape($vb[$r])]=($c==""&&$k["null"]?"NULL":q(csv_value($c)));}$M[]=$P;}}$J=(!$M||driver()->insertUpdate($a,$M,$zi));if($J)driver()->commit();queries_redirect(remove_from_uri("page|next"),lang(237,$na),$J);driver()->rollback();}}}}$Ek=adminer()->tableName($T);if(is_ajax()){page_headers();ob_start();}else
page_header(lang(59).": $Ek",$j,[],"",(!$l&&support("table")),($l?doc_link([JUSH=>driver()->tableHelp($a,is_view($T))]):""));$P=null;if(isset($hj["insert"])||!support("table")){$P="";foreach((array)$_GET["where"]as$X){$Y=$X["val"];if(is_array($Y))$Y=(count($Y)==1&&preg_match('~^val-(.*)~s',reset($Y),$A)?$A[1]:"");if($X["col"]!=""&&$Y!=""&&($X["op"]=="="||(!$X["op"]&&(is_array($X["val"])||!preg_match('~[_%]~',$Y)))))$P
.="&set[".url_escape(bracket_escape($X["col"]))."]=".url_escape($Y);}}adminer()->selectLinks($T,$P);if(!$e&&support("table"))echo"<p class='error'>".lang(238)."\n";else{echo"<form id='form'>\n","<div hidden>";hidden_fields_get();echo(DB!=""?input_hidden("db",DB).(isset($_GET["ns"])?input_hidden("ns",$_GET["ns"]):""):""),input_hidden("select",$a),"</div>\n";adminer()->selectColumnsPrint($N,$e);adminer()->selectSearchPrint($Z,$uj,$v,$T);adminer()->selectOrderPrint($D,$wh,$v);adminer()->selectLimitPrint($y);if($Wk!==null)adminer()->selectLengthPrint($Wk);adminer()->selectActionPrint($v);$ck=[];foreach((array)$_GET["where"]as$X){if($X["op"]=="SQL")$ck[]=$X["val"];}$gk=($ck&&$_SERVER["HTTP_SEC_FETCH_SITE"]!="same-origin"?hash_hmac('sha256',json_encode([$a,$ck]),$_SESSION["token"]):"");echo($gk?input_hidden("sql_sig",$gk):""),"</form>\n";if($gk&&$_GET["sql_sig"]!==$gk){echo"<p class='error'>".lang(118).' '.lang(119)."\n";page_footer();exit;}$E=$_GET["page"];$Td=null;if($E=="last"){$Td=get_val(count_rows($a,$Z,$kf,$q));$E=floor(max(0,intval($Td)-1)/$y);}$zj=$N;$fe=$q;if(!$zj){$zj[]="*";$Kb=convert_fields($e,$l,$N);if($Kb)$zj[]=substr($Kb,2);}foreach($N
as$w=>$X){$k=$l[idf_unescape($X)];if($k&&($Ba=convert_field($k)))$zj[$w]="$Ba AS $X";}if(JUSH=="pgsql"||JUSH=="mssql"){foreach((array)$_GET["columns"]as$w=>$X){if(isset($zj[$w])&&$X["fun"])$zj[$w].=" AS ".idf_escape(apply_sql_function($X["fun"],($X["col"]!=""?$X["col"]:"*")));}}if(!$kf&&$Gl){foreach($Gl
as$w=>$X){$zj[]=idf_escape($w);if($fe)$fe[]=idf_escape($w);}}$J=driver()->select($a,$zj,$Z,$fe,$D,$y,$E,true);if(!is_object($J))echo"<p class='error'>".(adminer()->error()?:lang(32))."\n";else{if(JUSH=="mssql"&&$E)$J->seek($y*$E);$Vc=[];$M=[];while($L=$J->fetch_assoc()){if($E&&JUSH=="oracle")unset($L["RNUM"]);$M[]=$L;}$qe=($y&&(support("cursor")?$_GET["next"]!="":count($M)>=$y));if(is_ajax()&&$qe)header("X-Next-Page: ".pagination_href($E+1));if($_GET["modify"]&&$M){$gg=max_input_vars(count($M[0])+1,20);echo($gg&&count($M)>$gg?"<p class='error'>".max_input_vars_error()."\n":"");}echo"<form method='post' enctype='multipart/form-data'".on_upload_progress($Ml).">\n";if($_GET["page"]!="last"&&$y&&$q&&$kf&&JUSH=="sql")$Td=get_val(" SELECT FOUND_ROWS()");if(!$M)echo"<p class='message'>".lang(22)."\n";else{$Na=adminer()->backwardKeys($a,$Ek);$fj=[];reset($N);foreach($M[0]as$w=>$X){if(!isset($Gl[$w])){$X=idx($_GET["columns"],key($N))?:[];$fj[$w]=["fun"=>$X["fun"],"col"=>($N?$X["col"]:$w)];next($N);}}echo"<div class='scrollable'>","<table id='table' class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').on('keydown','editingKeydown').">\n","<thead><tr>".(!$q&&$N?"":"<td class='hover check sticky'><input type='checkbox' id='all-page' class='jsonly' title='".lang(239)."'".on('click','formCheck','^check').">");$Pg=[];$Pi=1;foreach($fj
as$w=>$X){$k=$l[$X["col"]];$B=($k?adminer()->fieldName($k,$Pi):($X["fun"]?($X["col"]!=""?h($X["col"]):"*"):h($w)));if($B!=""){$Pi++;$Pg[$w]=$B;$d=idf_escape($w);$Ee=remove_from_uri('(order|desc)[^=]*|page|next').'&order[0]='.url_escape($w);$nc="&desc[0]=1";$Vj=preg_replace('~ DESC( NULLS LAST)?$~','',$D[0]);$Xj=($Vj==$d||$Vj==$w);echo"<th id='th[".h(bracket_escape($w))."]'".($Xj?" aria-sort='".($Vj==$D[0]?"ascending":"descending")."'":"").">";$ae=apply_sql_function(h($X["fun"]),$B);$Wj=isset($k["privileges"]["order"])||$X["fun"];echo($Wj?"<a href='".h($Ee.($Xj&&$Vj==$D[0]?$nc:''))."'>$ae</a>":$ae),doc_link([JUSH=>idx($k,"doc")]);$og=($Wj?"<a href='".h($Ee.$nc)."' title='".lang(64)."' class='text'> ↓</a>":'');if(!$X["fun"]&&isset($k["privileges"]["where"]))$og
.="<a href='#fieldset-search' title='".lang(18)."' class='text jsonly'".on('click','selectSearch',$w)."> =</a>";echo($og?"<span class='column'>$og</span>":"");}}$Lf=[];if($_GET["modify"]){foreach($M
as$L){foreach($L
as$w=>$X)$Lf[$w]=max($Lf[$w],min(40,utf8_length((string)$X)));}}$_e=[];$ze=[];foreach((array)$_GET["where"]as$X){$X+=["col"=>"","op"=>"","val"=>""];$c=$X["col"];$tj=$X["val"];if(!is_array($tj)&&($tj!=""||preg_match('~NULL$~',$X["op"]))&&(!$X["op"]||in_array($X["op"],adminer()->operators($T)))){$Nf=strtr(preg_quote($tj),["%"=>".*?","_"=>"."]);$hi=["LIKE %%"=>$Nf,"ILIKE %%"=>$Nf,"REGEXP"=>$tj]+(JUSH=="pgsql"?["~"=>$tj,"~*"=>$tj]:[])+($c!=""?[]:["="=>'^'.preg_quote($tj).'\z',"IN"=>'^(?:'.implode("|",array_map('preg_quote',array_map('trim',explode(",",$tj)))).')\z',"LIKE"=>"^$Nf\\z","ILIKE"=>"^$Nf\\z","FIND_IN_SET"=>'(?<=^|,)'.preg_quote($tj).'(?=,|\z)',]);foreach(($c!=""?[$c=>$l[$c]]:$l)as$B=>$k){if($c!=""||is_searchable($k,$X)){$mh=$X["op"]?:(!preg_match('~'.text_type().'~',$k["type"])?"IN":(preg_match('~%~',$tj)?"LIKE":"LIKE %%"));if(isset($hi[$mh])){$nb=preg_match('~^ILIKE|\*$~',$mh)||($mh!="~"&&preg_match('~^(sql|mssql|sqlite)$~',JUSH));$_e[$B][]="(?".($nb?"i":"").":$hi[$mh])";}elseif($mh=="IS NULL"&&$c=="")$ze[$B]=true;}}}}echo($Na?"<th>".lang(240):"")."<tbody>\n";if(is_ajax())ob_end_clean();foreach(adminer()->rowDescriptions($M,$Qd)as$Jg=>$L){$Dl=unique_array($M[$Jg],$v);if(!$Dl){$Dl=[];foreach($M[$Jg]as$w=>$X){if(!in_array(idx(idx($fj,$w,[]),"fun"),driver()->grouping))$Dl[$w]=$X;}}$El="";$r=0;foreach($Dl
as$w=>$X){$ej=idx($fj,$w,[]);if($N&&$ej&&!isset($l[$ej["col"]]))continue;$ae=idx($ej,"fun","");$c=($ae?$ej["col"]:$w);$k=(array)$l[$c];$jf=is_blob($k);if(!$ae&&strlen($X)>64&&driver()->md5(idf_escape($c),$k)){$ae="md5";$X=md5($jf?(string)driver()->value($X,$k):$X);}if($ae){$El
.="&fun[$r]=".url_escape($ae)."&col[$r]=".url_escape($c).($X!==null?"&val[$r]=".url_escape($X===false?"f":$X):"");$r++;}else$El
.="&".($X!==null?"where[".url_escape(bracket_escape($c))."]=".url_escape($X===false?"f":$X):"null[]=".url_escape($c));}echo"<tr>".(!$q&&$N?"":"<td class='hover check sticky'>".($kf||information_schema(DB)?"":"<a href='".h(ME."edit=".url_escape($a).$El)."' class='edit'>".lang(241)."</a> ").checkbox("check[]",substr($El,1),in_array(substr($El,1),(array)$_POST["check"])));foreach($L
as$w=>$X){if(isset($Pg[$w])){$ae=$fj[$w]["fun"];$c=$fj[$w]["col"];$k=(array)$l[$w];if($X!=""&&(!isset($Vc[$w])||$Vc[$w]!=""))$Vc[$w]=(is_mail($X)?$Pg[$w]:"");$z="";if(is_blob($k)&&$X!="")$z=ME.'download='.url_escape($a).'&field='.url_escape($w).$El;if(!$z&&$X!==null){foreach((array)$Qd[$w]as$n){if(count($Qd[$w])==1||end($n["source"])==$w){$z="";foreach($n["source"]as$r=>$Yj)$z
.=where_link($r,$n["target"][$r],$M[$Jg][$Yj]);$z=($n["db"]!=""?preg_replace('~&db=[^&]*~',"&db=".url_escape($n["db"]),ME):ME).'select='.url_escape($n["table"]).$z;if($n["ns"]!="")$z=preg_replace('~&ns=[^&]*~',"&ns=".url_escape($n["ns"]),$z);if(count($n["source"])==1)break;}}}if($ae=="count"&&$c==""){$z=ME."select=".url_escape($a);$r=0;foreach((array)$_GET["where"]as$W){if(!array_key_exists($W["col"],$Dl))$z
.=where_link($r++,$W["col"],$W["val"],$W["op"]);}foreach($Dl
as$tf=>$W){if(idx(idx($fj,$tf,[]),"fun")){$z="";break;}$z
.=where_link($r++,$tf,$W);}}$Fe=select_value($X,$z,$k,$Wk,($ae?[]:idx($_e,$w,[])));if($X===null&&!$ae&&isset($ze[$w]))$Fe="<mark>$Fe</mark>";$t=bracket_escape($El);$s=h("val[$t][".bracket_escape($w)."]");$ti=idx(idx($_POST["val"],$t),bracket_escape($w));$Jl=idx($k["privileges"],"update")&&!is_identity_always($k);$Qc=$M[$Jg][$w];$Rc=!is_array($L[$w])&&!is_blob($k)&&is_utf8($Qc)&&!$ae&&!$k["generated"]&&$Jl;$V=($ae=="min"||$ae=="max"?$l[$c]["type"]:$k["type"]);$Vk=preg_match('~text|json|lob~',$V);$lf=preg_match(number_type(),$V)||preg_match('~^(avg|ceil|char_length|count|count distinct|floor|len|length|round|sum|time_to_sec)$~',$ae);echo"<td id='$s'".($lf&&($X===null||is_numeric(strip_tags($Fe))||$V=="money")?" class='number'":"");if(($_GET["modify"]&&$Rc&&$Qc!==null)||$ti!==null){$le=h($ti!==null?$ti:$Qc);echo">".($Vk?"<textarea name='$s' cols='30' rows='".(substr_count($Qc,"\n")+1)."'>\n$le</textarea>":"<input name='$s' value='$le' size='$Lf[$w]'>");}else{$Vf=strpos($Fe,"<i>…</i>");$Pc=adminer()->editVal($Qc,$k);echo($Jl?" data-text='".($Vf?2:($Vk?1:0))."'".($Rc?"":" data-warning='".lang(242)."'").($Rc&&!$Vf&&html_entity_decode(strip_tags($Fe),ENT_QUOTES,"UTF-8")!==$Pc?" data-value='".h($Pc)."'":""):"").">$Fe";}}}if($Na)echo"<td>";adminer()->backwardKeysPrint($Na,$M[$Jg]);echo"</tr>\n";}if(is_ajax())exit;echo"</table>\n","</div>\n";}if(!is_ajax()){$ma=get_settings("adminer_import");if($M||$E||$qe){$ld=true;if($_GET["page"]!="last"){if(!$y||(count($M)<$y&&($M||!$E)))$Td=($E?$E*$y:0)+count($M);elseif(JUSH!="sql"||!$kf){$Td=($kf?null:found_rows($T,$Z));$ld=!driver()->hasEstimatedRows();if($Td===null||(!$ld&&$Td<max(1e4,2*($E+1)*$y))){$Td=first(slow_query(count_rows($a,$Z,$kf,$q)));$ld=true;}}}if(!support("cursor"))$qe=(($Td===false?count($M)+1:$Td-$E*$y)>$y);$Nh=($y&&($qe||$E));if($Nh)echo($qe?'<p><a href="'.h(pagination_href($E+1)).'" class="loadmore"'.on('click','selectLoadMore',lang(243)).'>'.lang(244).'</a>':''),"\n";echo"<div class='footer'><div>\n";if($Nh){$eg=($Td===false?$E+($M?(count($M)>=$y?2:1):0):floor(($Td-1)/$y));echo"<fieldset><legend>".lang(245)."</legend>";if(!support("cursor")){echo
pagination(0,$E).($E>5?" …":"");for($r=max(1,$E-4);$r<min($eg,$E+5);$r++)echo
pagination($r,$E);if($eg>0)echo($E+5<$eg?" …":""),($ld&&$Td!==false?pagination($eg,$E):" <a href='".h(remove_from_uri("page")."&page=last")."' title='~$eg'>".lang(246)."</a>");}else
echo
pagination(0,$E).($E>1?" …":""),($E?pagination($E,$E):""),($qe?pagination($E+1,$E)." …":"");echo"</fieldset>\n";}echo"<fieldset>","<legend>".lang(247)."</legend>";$vc=($ld?"":"~ ").$Td;$xf=($Td!==false?($ld?"":"~ ").lang(173,$Td):"");echo
checkbox("all",1,0,$xf,on('click','countRows',$vc))."\n","</fieldset>\n";if(adminer()->selectCommandPrint())echo'<fieldset',($_GET["modify"]?'':" title='".lang(174)."'"),'>
<legend><a href=\'',h($_GET["modify"]?remove_from_uri("modify"):relative_uri()."&modify=1"),'\'>',lang(248),'</a></legend><div>
<input type=\'submit\' id=\'save\' value=\'',lang(24),'\'',($_GET["modify"]||$_POST["val"]?'':" class='jsonly' disabled"),'>
</div></fieldset>

<fieldset><legend>',lang(144),' <span id="selected"></span></legend><div>
<input type=\'submit\' name=\'edit\' value=\'',lang(20),'\'>
',(support("sql")?"<input type='submit' name='clone' value='".lang(249)."'>\n":""),'<input type=\'submit\' name=\'delete\' value=\'',lang(28),'\'',confirm(),'>
</div></fieldset>
';$Rd=adminer()->dumpFormat();foreach((array)$_GET["columns"]as$d){if($d["fun"]||($d["col"]!=""&&!isset($l[$d["col"]]))){unset($Rd['sql']);break;}}if($Rd){print_fieldset("export",lang(81)." <span id='selected2'></span>");$Jh=adminer()->dumpOutput();echo($Jh?html_select("output",$Jh,$ma["output"])." ":""),html_select("format",$Rd,$ma["format"])," <input type='submit' name='export' value='".lang(81)."'>\n","</div></fieldset>\n";}adminer()->selectEmailPrint(array_filter($Vc,'strlen'),$e);echo"</div></div>\n";}if(adminer()->selectImportPrint())echo"<p>","<a href='#import' class='toggle'>".lang(80)."</a>","<span id='import'".($_POST["import"]?"":" class='hidden'").">: ",($Ml?input_hidden(ini_get("session.upload_progress.name"),$Ml):""),file_input(" name='csv_file'"," ".html_select("separator",["csv"=>"CSV,","csv;"=>"CSV;","tsv"=>"TSV"],$ma["format"])." <input type='submit' name='import' value='".lang(80)."'>".($Ml?" <progress class='jsonly hidden' max='1' value='0'></progress>":"")),"</span>";echo
input_token(),"</form>\n",(!$q&&$N?"":script("tableCheck();"));}}}if(is_ajax()){ob_end_clean();exit;}}elseif(isset($_GET["variables"])){$Q=isset($_GET["status"]);page_header($Q?lang(87):lang(86));$cm=($Q?adminer()->showStatus():adminer()->showVariables());if(!$cm)echo"<p class='message'>".lang(22)."\n";else{echo"<table>\n";foreach($cm
as$L){echo"<tr>";$w=array_shift($L);echo"<th><code class='jush-".JUSH.($Q?"status":"set")."'>".h($w)."</code>";foreach($L
as$X)echo"<td>".nl_br(h($X));}echo"</table>\n";}}elseif(isset($_GET["script"])){header("Content-Type: application/json; charset=utf-8");if($_GET["script"]=="db"){$vk=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];foreach(table_status()as$B=>$T){json_row("Comment-$B",h($T["Comment"]).($T["Error"]?" <span class='error'>".h($T["Error"])."</span>":""));if(!is_view($T)||preg_match('~materialized~i',$T["Engine"])){foreach(["Engine","Collation"]as$w)json_row("$w-$B",h($T[$w]));foreach(array_keys($vk+["Auto_increment"=>0,"Rows"=>0])as$w){if(array_key_exists($w,$T))json_row("$w-$B",format_status($T,$w));if($T[$w]!=""&&isset($vk[$w]))$vk[$w]+=($T["Engine"]!="InnoDB"||$w!="Data_free"?$T[$w]:0);}}}if(function_exists('Adminer\db_status'))$vk=db_status();foreach($vk
as$w=>$X)json_row("sum-$w",adminer()->formatSizeValue($X));json_row("");}else{foreach(count_tables(adminer()->databases(false))as$h=>$X){json_row("tables-$h",format_number($X));json_row("size-$h",db_size($h));}json_row("");}exit;}else{if(!isset($_GET["select"])&&support("single_table")){$U=tables_list();if($U)redirect(ME.(support("table")?"table=":"select=").url_escape(key($U)));}$lg=ME.(isset($_GET["select"])?"select=&":"");$Nk=array_merge((array)$_POST["tables"],(array)$_POST["views"]);if($Nk&&!$j&&!$_POST["search"]){$J=true;$pg="";if(JUSH=="sql"&&$_POST["tables"]&&count($_POST["tables"])>1&&($_POST["drop"]||$_POST["truncate"]||$_POST["copy"]))queries("SET foreign_key_checks = 0");if($_POST["truncate"]){if($_POST["tables"])$J=truncate_tables($_POST["tables"]);$pg=lang(250);}elseif($_POST["move"]){$J=move_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$pg=lang(251);}elseif($_POST["copy"]){$J=copy_tables((array)$_POST["tables"],(array)$_POST["views"],$_POST["target"]);$pg=lang(252);}elseif($_POST["drop"]){if($_POST["views"])$J=drop_views($_POST["views"]);if($J&&$_POST["tables"])$J=drop_tables($_POST["tables"]);$pg=lang(253);}elseif(JUSH=="sqlite"&&$_POST["check"]){foreach((array)$_POST["tables"]as$S){foreach(get_rows("PRAGMA integrity_check(".q($S).")")as$L)$pg
.="<b>".h($S)."</b>: ".h($L["integrity_check"])."<br>";}}elseif(JUSH=="mssql"&&$_POST["check"]){foreach((array)$_POST["tables"]as$S){foreach(get_rows("DBCC CHECKTABLE (".q(table($S)).") WITH TABLERESULTS")as$L)$pg
.="<b>".h($S)."</b>: ".h($L["MessageText"])."<br>";}}elseif(JUSH!="sql"){$J=(JUSH=="sqlite"?queries("VACUUM"):apply_queries("VACUUM".($_POST["optimize"]?" ANALYZE":""),(array)$_POST["tables"]));$pg=lang(254);}elseif(!$_POST["tables"])$pg=lang(19);elseif($J=queries(($_POST["optimize"]?"OPTIMIZE":($_POST["check"]?"CHECK":($_POST["repair"]?"REPAIR":"ANALYZE")))." TABLE ".implode(", ",array_map('Adminer\idf_escape',$_POST["tables"])))){while($L=$J->fetch_assoc())$pg
.="<b>".h($L["Table"])."</b>: ".h($L["Msg_text"])."<br>";}queries_redirect(relative_uri(),$pg,$J);}page_header(($_GET["ns"]==""?lang(17).": ".h(DB):lang(16).": ".h($_GET["ns"])),$j,true);if(adminer()->homepage()){if($_GET["ns"]!==""){$D=$_GET["order"];$Yd=($D||support("fast_status"));echo"<div>\n","<h3 id='tables-views'>".lang(255)."</h3>\n";$Mk=($Yd?table_status():tables_list());$Hd=$_GET["filter"];if($Hd!=""){foreach($Mk
as$S=>$Q){if(stripos("$S",$Hd)===false)unset($Mk[$S]);}}if(!$Mk)echo"<p class='message'>".lang(19)."\n";else{echo"<form method='post'>\n";if(support("table")){echo"<fieldset><legend>".lang(15)." <span id='selected2'></span></legend><div>";$mh=idx($_POST,"op",JUSH=="elastic"?"should":"LIKE %%");echo
html_select("op",adminer()->operators(),$mh);$I=($_POST?$_POST["query"]:$_GET["query"]);echo" <input type='search' name='query' value='".h($I!=""?$I:$Hd)."'".on('keydown','submitKeydown','search').">"," <input type='submit' name='search' value='".lang(18)."'>\n","</div></fieldset>\n";if(!$j&&(!$_POST||$_POST["search"])&&$I!="")search_tables($I,$mh);}echo"<div class='scrollable'>\n","<table class='nowrap checkable odds'".on('click','tableClick').on('dblclick','tableClick').">\n",'<thead><tr>','<td class="hover"><input id="check-all" type="checkbox" class="jsonly" title="'.lang(168).'"'.on('click','formCheck','^(tables|views)\[').'>','<th class="sticky"'.(!$D&&!preg_match('~^(sqlite|mongo)$~',JUSH)?" aria-sort='ascending'":'').'><a href="'.h(substr($lg,0,-1)).'">'.lang(149).'</a>';$e=["Engine"=>[lang(256).'']];$ub=collations();if($ub)$e["Collation"]=[lang(140).''];if(function_exists('Adminer\alter_table'))$e["Data_length"]=[lang(257).'',"create",lang(50),];if(support("indexes"))$e["Index_length"]=[lang(258).'',"indexes",lang(152),];$e["Data_free"]=[lang(259).'',"edit",lang(51)];if(function_exists('Adminer\alter_table'))$e["Auto_increment"]=[lang(57).'',"auto_increment=1&create",lang(50),];$e["Rows"]=[lang(260).'',"select",lang(47),];if(support("comment"))$e["Comment"]=[lang(56).'',];$Ca=['Engine','Collation','Comment'];foreach($e
as$w=>$d)echo"<th".($D==$w?" aria-sort='".(in_array($w,$Ca)?"ascending":"descending")."'":"")."><a href='".h($lg)."order=$w'>$d[0]</a>";echo"<tbody>\n";if($D){uasort($Mk,function($da,$Ka)use($D,$Ca){$K=($da[$D]<$Ka[$D]?-1:($da[$D]>$Ka[$D]?1:0));return(in_array($D,$Ca)?$K:-$K);});}$U=0;$vk=["Data_length"=>0,"Index_length"=>0,"Data_free"=>0];foreach($Mk
as$B=>$Q){$fm=($Yd?is_view($Q):$Q!==null&&!preg_match('~table|sequence~i',$Q));$Q=($Yd?$Q:['Engine'=>$Q]);$s=h("Table-".$B);echo'<tr><td class="hover">'.checkbox(($fm?"views[]":"tables[]"),$B,in_array("$B",$Nk,true),"","","",$s),'<th class="sticky">'.(support("table")||support("indexes")?"<a href='".h(ME)."table=".url_escape($B)."' title='".lang(48)."' id='$s'>".h($B).'</a>':h($B));if($fm&&!preg_match('~materialized~i',$Q['Engine'])){$bl=lang(148);echo'<td colspan="'.(count($e)-(support("comment")?2:1)).'">'.(support("view")?"<a href='".h(ME)."view=".url_escape($B)."' title='".lang(49)."'>$bl</a>":$bl),"<td align='right'><a href='".h(ME)."select=".url_escape($B)."' title='".lang(47)."'>?</a>";if(support("comment"))echo'<td>'.h($Q['Comment']);}else{if($Yd){foreach(array_keys($vk)as$w)$vk[$w]+=($Q["Engine"]!="InnoDB"||$w!="Data_free"?idx($Q,$w):0);}foreach($e
as$w=>$d){$s=" id='$w-".h($B)."'";echo($d[1]?"<td align='right'>".($w=="Index_length"&&$Q["invalid_index"]?"<span class='error'>INVALID</span> ":"")."<a href='".h(ME."$d[1]=").url_escape($B)."'$s title='$d[2]'>".format_status($Q,$w)."</a>":"<td$s>".h(idx($Q,$w,'?')).($w=="Comment"&&$Q["Error"]?" <span class='error'>".h($Q["Error"])."</span>":""));}$U++;}echo"\n";}echo"<tr><td class='hover'><th class='sticky'>".lang(261,count($Mk)),"<td>".h(JUSH=="sql"?get_val("SELECT @@default_storage_engine"):""),($ub?"<td>".h(db_collation(DB,$ub)):'');if($Yd&&function_exists('Adminer\db_status'))$vk=db_status();foreach($vk
as$w=>$uk)echo($e[$w]?"<td align='right' id='sum-$w'>".($Yd?adminer()->formatSizeValue($uk):""):"");echo"\n","</table>\n",($Yd?'':script("ajaxSetHtml('".js_escape(ME)."script=db');")),"</div>\n";if(!information_schema(DB)){$Yl="<input type='submit' value='".lang(262)."'".on_help("VACUUM")."> ";$rh="<input type='submit' name='optimize' value='".lang(263)."'".on_help(JUSH=="sql"?"OPTIMIZE TABLE":"VACUUM ANALYZE")."> ";$Ai=(JUSH=="sqlite"?$Yl."<input type='submit' name='check' value='".lang(264)."'".on_help("PRAGMA integrity_check")."> ":(JUSH=="pgsql"?$Yl.$rh:(JUSH=="mssql"?"<input type='submit' name='check' value='".lang(264)."'".on_help("DBCC CHECKTABLE")."> ":(JUSH=="sql"?"<input type='submit' value='".lang(265)."'".on_help("ANALYZE TABLE")."> ".$rh."<input type='submit' name='check' value='".lang(264)."'".on_help("CHECK TABLE")."> "."<input type='submit' name='repair' value='".lang(266)."'".on_help("REPAIR TABLE")."> ":"")))).(function_exists('Adminer\truncate_tables')?"<input type='submit' name='truncate' value='".lang(267)."'".confirm().on_help(JUSH=="sqlite"?"DELETE":"TRUNCATE".(JUSH=="pgsql"?"":" TABLE"))."> ":"").(function_exists('Adminer\drop_tables')?"<input type='submit' name='drop' value='".lang(145)."'".confirm().on_help("DROP TABLE").">":"");echo($Ai?"<div class='footer'><div>\n<fieldset><legend>".lang(144)." <span id='selected'></span></legend><div>$Ai\n</div></fieldset>\n":"");$g=(support("scheme")?adminer()->schemas():adminer()->databases());if(count($g)!=1&&function_exists('Adminer\move_tables')){echo"<fieldset><legend>".lang(268)." <span id='selected3'></span></legend><div>";$h=(isset($_POST["target"])?$_POST["target"]:(support("scheme")?$_GET["ns"]:DB));echo($g?html_select("target",$g,$h):'<input name="target" value="'.h($h).'" autocapitalize="off">'),"</label> <input type='submit' name='move' value='".lang(131)."'>",(support("copy")?" <input type='submit' name='copy' value='".lang(29)."'> ".checkbox("overwrite",1,$_POST["overwrite"],lang(269)):""),"</div></fieldset>\n";}echo"<input type='hidden' name='all' value=''".on('click','countTables',$U).">\n",input_token(),"</div></div>\n";}echo"</form>\n",script("tableCheck();");}echo(function_exists('Adminer\alter_table')?"<p class='links hover'><a href='".h(ME)."create='>".lang(82)."</a>\n":''),(support("view")?"<a href='".h(ME)."view='>".lang(83)."</a>\n":""),"</div>\n";}}}page_footer();