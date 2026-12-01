#!/usr/bin/env bash
# Regenerates the LeapInvoice banner HTML files and their PNG exports.
# Usage: ./build.sh   (needs Google Chrome installed for the PNG step)
set -euo pipefail
cd "$(dirname "$0")"

LINK="https://leapinvoice.com/en?utm_source=aldtabstudio&amp;utm_medium=banner&amp;utm_campaign=leapinvoice&amp;utm_content="

read -r -d '' BASE_CSS <<'EOF' || true
*{box-sizing:border-box;margin:0;padding:0}
html,body{background:transparent}
.ad{position:relative;overflow:hidden;display:flex;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;color:#111827;background:linear-gradient(135deg,#ffffff 0%,#f0fdfa 60%,#ccfbf1 100%);border:1px solid #99f6e4;text-decoration:none;-webkit-font-smoothing:antialiased}
.ad:before{content:"";position:absolute;width:220px;height:220px;right:-70px;bottom:-90px;border-radius:50%;background:rgba(45,212,191,.22)}
.z{position:relative;z-index:1}
.logo{font-weight:800;letter-spacing:-.02em;white-space:nowrap}
.logo span{color:#0d9488}
.h{font-weight:800;letter-spacing:-.02em;line-height:1.1}
.h em{font-style:normal;color:#0d9488}
.sub{color:#4b5563;font-weight:500}
.cta{display:inline-block;background:#0d9488;color:#fff;font-weight:700;border-radius:8px;white-space:nowrap;box-shadow:0 4px 10px rgba(13,148,136,.3)}
.badge{display:inline-block;font-weight:700;color:#0f766e;background:#ccfbf1;border:1px solid #99f6e4;border-radius:999px;white-space:nowrap}
.checks{list-style:none;font-weight:600;color:#374151;display:flex;flex-direction:column}
.checks li{white-space:nowrap}
.checks li:before{content:"";display:inline-block;width:1.15em;height:1.15em;margin-right:.45em;vertical-align:-.22em;border-radius:50%;background:#0d9488 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3E%3Cpath fill='none' stroke='white' stroke-width='3' stroke-linecap='round' stroke-linejoin='round' d='M5.5 10.5l3 3 6-7'/%3E%3C/svg%3E") center/80% no-repeat}
.stats{display:flex;justify-content:space-between;text-align:center}
.stats b{display:block;color:#0f766e;font-weight:800;letter-spacing:-.02em}
.stats span{color:#6b7280;font-weight:600}
.inv{background:#fff;border-radius:.8em;box-shadow:0 .6em 1.6em rgba(15,118,110,.2);padding:1em;color:#374151;font-weight:600}
.inv .top{display:flex;justify-content:space-between;align-items:center}
.inv .t{font-weight:800;color:#111827;letter-spacing:.06em}
.inv .no{color:#9ca3af}
.inv .to{color:#6b7280;margin:.35em 0 .7em;font-weight:500}
.inv .row{display:flex;justify-content:space-between;padding:.25em 0}
.inv .row.vat{color:#6b7280}
.inv .tot{display:flex;justify-content:space-between;align-items:center;border-top:1px solid #e5e7eb;margin-top:.4em;padding-top:.55em;font-weight:800;color:#111827}
.inv .tot span:last-child{color:#0f766e;font-size:1.3em}
.inv .paid{display:inline-block;margin-top:.6em;font-weight:700;color:#047857;background:#d1fae5;border-radius:999px;padding:.2em .8em}
EOF

INVOICE='<div class="inv"><div class="top"><span class="t">INVOICE</span><span class="no">#1042</span></div><div class="to">Billed to Nordic Studio</div><div class="row"><span>Design</span><span>€700</span></div><div class="row"><span>Development</span><span>€300</span></div><div class="row vat"><span>VAT 25%</span><span>€250</span></div><div class="tot"><span>Total</span><span>€1,250</span></div><span class="paid">✓ Paid</span></div>'

# page <file> <width> <height> <body html> <extra css>
page() {
  cat > "$1.html" <<EOF
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=$2">
<title>LeapInvoice banner $2x$3</title>
<style>
$BASE_CSS
$5
</style></head>
<body><a class="ad" href="$LINK$2x$3" target="_blank" rel="noopener" style="width:$2px;height:$3px" aria-label="LeapInvoice: free invoicing software. Start free.">
$4
</a></body></html>
EOF
}

page leaderboard-728x90 728 90 '
<div class="z wrap">
  <div class="brand"><div class="logo">Leap<span>Invoice</span></div><div class="tag">10k+ invoices created</div></div>
  <div class="sep"></div>
  <div class="mid">
    <div class="h">Invoicing made <em>effortless</em></div>
    <ul class="checks"><li>Invoices &amp; PDFs</li><li>EU VAT reports</li><li>50+ currencies</li></ul>
  </div>
  <div class="mini"><span>€1,250</span><b>✓ Paid</b></div>
  <div class="go"><div class="cta">Start free &rarr;</div><div class="fine">Free forever · No card</div></div>
</div>' '
.wrap{display:flex;align-items:center;gap:14px;width:100%;padding:0 16px}
.logo{font-size:23px}.tag{font-size:11px;font-weight:600;color:#0f766e;margin-top:3px}
.sep{width:1px;height:50px;background:#99f6e4}
.mid{flex:1}.h{font-size:20px}
.checks{flex-direction:row;gap:10px;font-size:11.5px;margin-top:7px}
.mini{background:#fff;border-radius:8px;box-shadow:0 4px 12px rgba(15,118,110,.18);padding:7px 10px;transform:rotate(-4deg);text-align:center}
.mini span{display:block;font-size:14px;font-weight:800;color:#0f766e}
.mini b{display:inline-block;margin-top:3px;font-size:9.5px;color:#047857;background:#d1fae5;border-radius:999px;padding:2px 7px}
.go{text-align:center}.cta{font-size:14px;padding:10px 16px}.fine{font-size:10px;color:#6b7280;margin-top:5px;white-space:nowrap}'

page rectangle-300x250 300 250 "
<div class=\"z col\">
  <div class=\"head\"><div class=\"logo\">Leap<span>Invoice</span></div><span class=\"badge\">Free · No card</span></div>
  <div class=\"h\">Invoicing made <em>effortless</em></div>
  <ul class=\"checks\"><li>Invoices &amp; PDFs</li><li>Expense tracking</li><li>EU VAT reports</li><li>50+ currencies</li></ul>
  <div class=\"foot\"><div class=\"cta\">Start free &rarr;</div></div>
</div>
$INVOICE" '
.col{display:flex;flex-direction:column;padding:16px 16px 16px 18px;gap:9px;width:100%}
.head{display:flex;justify-content:space-between;align-items:center}
.logo{font-size:18px}.badge{font-size:10px;padding:3px 9px}
.h{font-size:25px;margin-top:2px}
.checks{font-size:11.5px;gap:5px}
.foot{margin-top:auto;display:flex;align-items:center;gap:9px}
.cta{font-size:14px;padding:10px 15px}.fine{font-size:10.5px;color:#6b7280}
.inv{position:absolute;right:14px;top:103px;width:120px;font-size:7.5px;transform:rotate(3deg);z-index:2}'

page skyscraper-160x600 160 600 "
<div class=\"z col\">
  <div class=\"logo\">Leap<span>Invoice</span></div>
  <div class=\"h\">Invoicing made <em>effortless</em></div>
  $INVOICE
  <ul class=\"checks\"><li>Invoices &amp; PDFs</li><li>Expense tracking</li><li>EU VAT reports</li><li>Client manager</li></ul>
  <div class=\"stats\"><div><b>10k+</b><span>invoices created</span></div><div><b>6</b><span>languages</span></div><div><b>50+</b><span>currencies</span></div></div>
  <div class=\"cta\">Start free &rarr;</div>
  <div class=\"fine\">Free forever plan<br>No credit card</div>
</div>" '
.col{display:flex;flex-direction:column;align-items:center;text-align:center;padding:22px 12px 18px;gap:15px;width:100%}
.logo{font-size:19px}.h{font-size:27px}
.inv{width:128px;font-size:8px;text-align:left;transform:rotate(-3deg)}
.checks{font-size:12px;gap:7px;text-align:left;align-self:flex-start;padding-left:6px}
.stats{width:100%;border-top:1px solid #99f6e4;border-bottom:1px solid #99f6e4;padding:8px 0}
.stats{flex-direction:column;gap:4px}.stats div{display:flex;align-items:baseline;gap:6px;padding-left:6px}.stats b{display:inline;font-size:15px;min-width:36px;text-align:left}.stats span{font-size:10.5px;white-space:nowrap;text-align:left}
.cta{margin-top:auto;font-size:15px;padding:11px 18px}
.fine{font-size:10.5px;color:#6b7280;line-height:1.4;margin-top:-6px}'

page mobile-320x50 320 50 '
<div class="z row">
  <div><div class="logo">Leap<span>Invoice</span></div><div class="sub">Free invoices, expenses &amp; VAT</div></div>
  <div class="cta">Start free</div>
</div>' '
.row{display:flex;align-items:center;gap:8px;width:100%;padding:0 8px 0 11px}
.row>div:first-child{flex:1}
.logo{font-size:16px}.sub{font-size:10px;margin-top:1px;white-space:nowrap}
.mini{font-size:10px;font-weight:800;color:#0f766e;background:#fff;border-radius:6px;padding:4px 6px;box-shadow:0 2px 6px rgba(15,118,110,.18);white-space:nowrap;transform:rotate(-4deg)}
.mini b{font-size:8px;color:#047857;background:#d1fae5;border-radius:999px;padding:1px 5px;margin-left:2px}
.cta{font-size:12.5px;padding:8px 11px;border-radius:6px}
.ad:before{width:120px;height:120px;right:-40px;bottom:-70px}'

CHROME="/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"
if [ -x "$CHROME" ]; then
  mkdir -p png
  for f in leaderboard-728x90 rectangle-300x250 skyscraper-160x600 mobile-320x50; do
    size=${f##*-}; w=${size%x*}; h=${size#*x}
    for scale in 1 2; do
      suffix=""; [ "$scale" = 2 ] && suffix="@2x"
      "$CHROME" --headless=new --disable-gpu --hide-scrollbars --force-device-scale-factor=$scale \
        --window-size=$w,$h --screenshot="$PWD/png/$f$suffix.png" "file://$PWD/$f.html" >/dev/null 2>&1
    done
  done
fi
echo "Built banners in $PWD"
