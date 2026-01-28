#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="/var/www/futurestarr_live/public_html"
MANIFEST="$ROOT_DIR/public/build/manifest.json"
ASSETS_DIR="$ROOT_DIR/public/assets"
TARGET="$ASSETS_DIR/app-v2.css"
WEBUSER="www-data"
BACKUP_DIR="$ROOT_DIR/storage/backups"
TIMESTAMP="$(date +%F_%H%M%S)"

mkdir -p "$ASSETS_DIR"
mkdir -p "$BACKUP_DIR"

# Backup existing target if present
if [ -f "$TARGET" ]; then
  cp -a "$TARGET" "$BACKUP_DIR/app-v2.css.bak.$TIMESTAMP"
  echo "Backed up existing $TARGET -> $BACKUP_DIR/app-v2.css.bak.$TIMESTAMP"
fi

copied_from_manifest=false

if [ -f "$MANIFEST" ]; then
  echo "Found manifest: $MANIFEST"
  # Look for likely keys. Commonly Vite manifests reference original path like "resources/css/app-v2.css" or "css/app-v2.css"
  for key in "resources/css/app-v2.css" "css/app-v2.css" "resources/css/app-v2.min.css" "css/app-v2.min.css"; do
    fileEntry=$(jq -r --arg key "$key" '.[$key].file // empty' "$MANIFEST" 2>/dev/null || true)
    if [ -n "$fileEntry" ]; then
      src="$ROOT_DIR/public/build/$fileEntry"
      if [ -f "$src" ]; then
        cp -a "$src" "$TARGET"
        echo "Copied built CSS from manifest: $src -> $TARGET"
        copied_from_manifest=true
        break
      else
        echo "Manifest entry found for $key but file missing: $src"
      fi
    fi
  done
else
  echo "Manifest not found at $MANIFEST"
fi

if [ "$copied_from_manifest" = false ]; then
  echo "Falling back to writing inline minified CSS to $TARGET"
  cat > "$TARGET" <<'CSS_FALLBACK'
.adsbygoogle,.adsense-wrapper,div[id^=aswift_],ins.adsbygoogle{min-width:300px!important;width:100%!important;display:block!important;overflow:hidden!important}.adsbygoogle,ins.adsbygoogle{flex:0 0 auto!important}.adsense-wrapper[data-ad-size=responsive]{min-height:250px}.fs-logo-guest{margin:-24px -24px -24px 9px!important}.fs-logo-auth{margin:3px!important}.btn-customm{margin-top:5px!important;display:inline-block;padding:10px 15px!important;color:#fff;background:transparent;border:2px solid #fff;border-radius:10px!important;text-align:center;text-decoration:none;font-size:12px!important;font-weight:700;transition:all .3s ease;line-height:13px!important;white-space:nowrap}.btn-customm:hover,.btn-customm:focus{background:#fff;color:#007bff;text-decoration:none}.btn-customm .header-icon{margin-right:8px;display:inline-block;vertical-align:middle}.fs-nav-links{display:flex;align-items:center;gap:6px}@media (max-width: 767px){.fs-nav-links{display:block}.btn-customm{width:100%;margin-top:10px!important;text-align:left}}#chat .spinnerloader{display:block;padding:9pc 0 0 8pc}#chat .fs-chat-status{position:absolute;top:2pc;left:2pc}.att_link{color:#00f!important}a#get_file{text-align:center;cursor:pointer}#support_attach{display:none}#supportattachname small{float:left;margin-right:5px}#supportattachname{line-height:1}#supportattachname div{color:red;cursor:pointer}#support_message{margin-bottom:0}.open-button{background-color:#555;color:#fff;padding:16px 20px;border:none;cursor:pointer;opacity:.8;position:fixed;bottom:23px;right:28px;width:280px}.open-button:hover{opacity:1}.chat-popup{display:none;position:fixed;bottom:0;right:15px;border:3px solid #151829;z-index:9;background:#151829}.form-container{max-width:300px;padding:10px;background-color:#151829}.form-container #query_msg{width:100%;padding:15px;margin:5px 0 22px;border:none;background:#f1f1f1;resize:none;min-height:200px}.form-container #support_message{width:100%;padding:0 5px;margin:5px 0 0;border:none;background:#f1f1f1;resize:none}.form-container input[type=text]{background:#f1f1f1}.form-container textarea:focus{background-color:#ddd;outline:none}.form-container .btn{background-color:#4caf50;color:#fff;padding:16px 20px;border:none;cursor:pointer;width:45%;margin-bottom:10px;opacity:.8;float:left}.form-container .btn:hover{opacity:1}.form-container .cancel{background-color:#d32f2f;color:#fff;padding:16px 20px;border:none;cursor:pointer;width:45%;margin-bottom:10px;opacity:.8;float:right}.popup-box{background-color:#fff;border:1px solid #b0b0b0;bottom:0;display:none;height:500px;position:fixed;right:70px;width:300px;font-family:Open Sans,sans-serif}.popup-box-on{display:block!important}.popup-head-left.pull-left{font-size:15px}.round.hollow{margin:0}.round.hollow a{border:2px solid #f44336!important;background:#f44336;border-radius:35px;color:#fff;font-size:23px;padding:10px 21px;text-decoration:none;font-family:Open Sans,sans-serif;position:fixed;left:85pc}.round.hollow a:hover{border:2px solid #000;border-radius:35px;color:#000}.popup-box .popup-head{background-color:#fff;clear:both;color:#7b7b7b;display:inline-table;font-size:21px;padding:7px 10px;width:100%;font-family:Oswald,sans-serif}.bg_none{background:transparent;border:none}.bg_none i{border:2px solid #b43e38!important;border-radius:25px;color:#b43e38!important;font-size:17px;height:33px;line-height:30px;width:33px}.bg_none:hover i{border:1px solid #000;color:#000}.popup-box .popup-head .popup-head-right{margin:11px 7px 0}.popup-head-left img{border:1px solid #7b7b7b;border-radius:50%;width:44px;margin-right:5px}.popup-messages-footer{background:#fff;bottom:0;position:absolute;width:100%}.popup-messages-footer>input{border-bottom:1px solid #b2b2b2!important;height:34px!important;margin:7px;padding:5px!important;border:none;width:95%!important}.popup-messages-footer .btn-footer{overflow:hidden;padding:2px 5px 10px 6px;width:100%}.simple_round{background:#d1d1d1;border-radius:50%;color:#4b4b4b!important;height:21px;padding:0 0 0 1px;width:21px}.popup-box .popup-messages{background:#151829}#support_chat_wrapper{height:350px;overflow:auto}.direct-chat-messages{padding:10px;transform:translate(0)}.popup-messages .chat-box-single-line{border-bottom:1px solid #b43e38!important;height:12px;margin:7px 0 20px;position:relative;text-align:center}.popup-messages abbr.timestamp{background:#b43e38;color:#fff;padding:0 11px}.popup-head-right .btn-group{display:inline-flex;margin:0 8px 0 0;vertical-align:top!important}.chat-header-button{background:#b43e38;border:1px solid #b43e38;border-radius:50%;font-size:14px;height:30px;width:30px;color:#fff}.popup-head-right .btn-group .dropdown-menu{border:none;min-width:122px;padding:0}.popup-head-right .btn-group .dropdown-menu li a{font-size:12px;padding:3px 10px;color:#303030}.popup-messages .direct-chat-text{background:#dfece7;border:1px solid #dfece7;border-radius:2px;color:#1f2121}.popup-messages .right .direct-chat-text{background:#fff}.right .direct-chat-text:after,.right .direct-chat-text:before{border-left-color:#fff}.popup-messages .direct-chat-timestamp{color:#fff;opacity:.6}.popup-messages .left .direct-chat-timestamp{float:right}.popup-messages .right .direct-chat-timestamp{float:left}.popup-messages .direct-chat-name{font-size:15px;font-weight:600;color:#fff;opacity:.9}.popup-messages .left .direct-chat-name{margin:0 0 0 49px!important}.popup-messages .right .direct-chat-name{margin:0 49px 0 0!important;float:right}.popup-messages .direct-chat-info{display:block;font-size:12px;margin-bottom:0}.popup-messages .big-round{margin:-9px 0 0!important}.popup-messages .direct-chat-img{border:1px solid #fff;background:#3f9684;border-radius:50%;height:40px;margin:-21px 0 0;width:40px}.left .direct-chat-img{float:left}.right .direct-chat-img{float:right}.direct-chat-reply-name{color:#fff;font-size:15px;margin:0 0 0 10px;opacity:.9}.direct-chat-img-reply-small{border:1px solid #fff;border-radius:50%;float:left;height:20px;margin:0 8px;width:20px;background:#b43e38!important}.popup-messages .direct-chat-msg{margin-bottom:10px;position:relative}.popup-messages .doted-border:after{background:transparent!important;border-right:2px dotted #fff!important;bottom:0;content:"";left:17px;position:absolute;top:0;width:2px;display:inline;z-index:-2}.direct-chat-text{background:#d2d6de;border:1px solid #d2d6de;border-radius:5px;color:#444;margin:5px 0 0 50px;padding:5px 10px;position:relative}.direct-chat-text:after,.direct-chat-text:before{border-color:transparent #d2d6de transparent transparent;border-style:solid;border-width:medium;content:" ";height:0;pointer-events:none;position:absolute;right:100%;top:15px;width:0}.direct-chat-text:after{border-width:5px;margin-top:-5px}.chat{margin-top:auto;margin-bottom:auto}.card{height:500px;border-radius:15px!important;background-color:#fffcf3!important}.contacts_body{padding:.75rem 0!important;overflow-y:auto;white-space:nowrap}.main_chat span,.main_chat p{color:#fff!important}.msg_card_body{overflow-y:auto}.card-header{border-radius:15px 15px 0 0!important;border-bottom:0!important;background:#b43e38!important}.card-footer{border-radius:0 0 15px 15px!important;border-top:0!important}.search{border-radius:15px 0 0 15px!important;border:0!important;color:gray!important}.search:focus{box-shadow:none!important;outline:0!important}.type_msg{background-color:#fffcf3!important;border:0!important;color:gray!important;height:60px!important;overflow-y:auto}.type_msg:focus{box-shadow:none!important;outline:0!important;color:gray}.attach_btn,.send_btn{background-color:#fffcf3!important;border:0!important;color:#b43e38!important;cursor:pointer;font-size:30px;font-weight:700}.attach_btn{border-radius:15px 0 0 15px!important}.send_btn{border-radius:0 15px 15px 0!important}.search_btn{border-radius:0 15px 15px 0!important;background-color:#0000004d!important;border:0!important;color:#fff!important;cursor:pointer}.contacts{list-style:none;padding:0}.contacts li{width:100%!important;padding:5px 10px;margin-bottom:15px!important}.contacts li.active{background-color:#fffcf3}.user_img{height:70px;width:70px;border:1.5px solid #f5f6fa;-o-object-fit:cover;object-fit:cover}.user_img_msg{height:40px;width:40px;border:1.5px solid #f5f6fa}.img_cont{position:relative;height:60px;width:70px;-o-object-fit:cover;object-fit:cover}.img_cont_msg{height:40px;width:40px}i.fa.fa-star{position:absolute;top:3.2em;left:2.9em;color:#ff0}i.fa.fa-star.off{position:absolute;top:3.9em;left:3.3em;color:#e2e209}.online_icon{position:absolute;height:15px;width:15px;background-color:#4cd137;border-radius:50%;bottom:.2em;right:.4em;border:1.5px solid #fff}.offline{background-color:#c23616!important}.user_info{margin:auto 0 auto 15px}.user_info a{font-size:20px;color:gray;font-weight:700}.user_info p{font-size:10px;color:#fff9}.video_cam{margin-left:0;margin-top:5px}.video_cam span{color:#fff;font-size:20px;cursor:pointer;margin-right:15px}.msg_cotainer{margin:auto 0 auto 10px;border-radius:25px;background-color:#151829;padding:10px;position:relative;color:#fff}.msg_cotainer_send{margin:auto 10px auto 0;border-radius:25px;background-color:#ab2a1d;padding:10px;position:relative;color:#fff}.msg_time{position:absolute;left:10px;bottom:-19px;color:gray;font-size:10px}.msg_time_send{position:absolute;right:0;bottom:-19px;color:gray;font-size:10px}.msg_head{position:relative}.action_menu_btn{position:absolute;right:10px;top:10px;color:#fff;cursor:pointer;font-size:20px}.action_menu{z-index:1;position:absolute;padding:15px 0;background-color:#fffcf3;color:gray;border-radius:15px;top:30px;right:15px;display:none;font-weight:700}.action_menu ul{list-style:none;padding:0;margin:0}.action_menu ul li{width:100%;padding:10px 15px;margin-bottom:5px}.action_menu ul li i{padding-right:10px}.action_menu ul li:hover{cursor:pointer;background-color:#0003}
CSS_FALLBACK
fi

# Fix permissions (owner and mode) - adjust www-data if your web user differs
if id "$WEBUSER" >/dev/null 2>&1; then
  chown "$WEBUSER":"$WEBUSER" "$TARGET"
fi
chmod 644 "$TARGET"

echo "Done. Final file: $TARGET"
echo "ls -l $TARGET"
ls -l "$TARGET"
