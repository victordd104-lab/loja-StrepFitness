<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kit 3 Conjunto Academia Feminino Top Legging Zero Transparência Fitness Suplex Cores</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; }
        html, body { overflow-x: hidden; width: 100%; max-width: 100%; background-color: #f5f5f5; }
        body { padding-top: 90px; padding-bottom: 70px; max-width: 500px; margin: 0 auto; position: relative; }
        .mobile-header { position: fixed; top: 0; left: 0; width: 100%; background: #fff; z-index: 9000; max-width: 500px; left: 50%; transform: translateX(-50%); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; padding: 10px 15px; height: 50px; }
        .actions-right { display: flex; align-items: center; gap: 15px; }
        .icon-btn { background: none; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 5px; }
        .icon-svg { width: 24px; height: 24px; display: block; }
        .cart-container { position: relative; display: flex; align-items: center; justify-content: center; }
        .cart-badge { position: absolute; top: -4px; right: -6px; background-color: #ff2b5e; color: white; font-size: 10px; font-weight: 700; height: 16px; min-width: 16px; border-radius: 8px; display: flex; align-items: center; justify-content: center; padding: 0 3px; border: 1px solid #fff; z-index: 2; }
        .tabs-bar { display: flex; align-items: center; padding: 0 15px; height: 40px; overflow-x: auto; white-space: nowrap; gap: 20px; background: #fff; border-bottom: 1px solid #eee; }
        .tabs-bar::-webkit-scrollbar { display: none; }
        .tab-item { font-size: 15px; color: #888; text-decoration: none; height: 100%; display: flex; align-items: center; position: relative; font-weight: 500; cursor: pointer; padding-bottom: 2px; }
        .tab-item.active { color: #000; font-weight: 700; }
        .tab-item.active::after { content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 2px; background-color: #000; }
        
        /* FOOTER ATUALIZADO */
        .footer { position:fixed; bottom:0; left:0; right:0; max-width:500px; margin:0 auto; background:white; border-top:1px solid #f3f4f6; height:70px; display:flex; z-index:9000; align-items: center; padding: 0 10px;}
        .footer-icons { display: flex; width: auto; gap: 4px; margin-right: 8px; }
        .footer-icon-btn { width:50px; text-align:center; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2px; background: none; border: none; cursor: pointer; padding: 0; }
        .footer-icon-btn img { width: 26px; height: 26px; display: block; object-fit: contain; }
        .footer-icon-btn span { font-size: 10px; font-weight: 700; color: #161823; line-height: 1; }
        .footer-actions { flex:1; display:flex; gap:10px; margin-left: 0; }
        .footer-btn { flex:1; padding:0 4px; border:none; border-radius: 24px; font-weight:700; font-size:15px; height: 46px; display: flex; flex-direction: column; align-items: center; justify-content: center; line-height: 1.1; text-align: center; cursor: pointer; }
        .add-to-cart-btn { background:#f1f1f2; color: #111; }
        .buy-now-btn { background:#fe2c55; color:white; }
        .buy-now-btn .buy-now-subtitle { font-size: 11px; font-weight: 500; opacity: 0.95; margin-top: 1px; }
        
        .modal-overlay { position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); display:none; z-index:10000; align-items:flex-end; justify-content:center; }
        .modal-overlay.active { display:flex; }
        .modal-content { background:white; width:100%; max-width:500px; border-radius:16px 16px 0 0; padding:16px; animation: slideUp 0.3s; max-height: 85vh; overflow-y: auto; display: flex; flex-direction: column; position: relative; }
        @keyframes slideUp { from { transform:translateY(100%); } to { transform:translateY(0); } }
        .modal-header { display:flex; gap:12px; margin-bottom:20px; position:relative; padding-bottom: 15px; border-bottom: 1px solid #f0f0f0; }
        .modal-product-image { width:100px; height:100px; border-radius:4px; object-fit:cover; display: block; }
        .modal-header-info { display: flex; flex-direction: column; justify-content: flex-end; }
        .price-row-modal { display: flex; align-items: center; gap: 8px; margin-bottom: 4px; }
        .modal-price { font-size:20px; font-weight:700; color:#fe2c55; }
        .modal-discount-badge { background: #fe2c55; color: white; font-size: 12px; padding: 2px 6px; border-radius: 4px; font-weight: bold; }
        .modal-old-price { font-size: 14px; color: #999; text-decoration: line-through; }
        .modal-selection-text { font-size: 14px; color: #666; margin-top: 4px; }
        .modal-close { position:absolute; right:0; top:0; font-size: 24px; color: #333; background: none; border: none; cursor: pointer; padding: 5px; }
        .option-group { margin-bottom:20px; }
        .option-title { font-weight:600; margin-bottom:10px; font-size: 14px; color: #333; }
        .color-options { display:flex; gap:10px; flex-wrap:wrap; }
        .color-option { border:1px solid #e0e0e0; border-radius:4px; cursor:pointer; width: 80px; height: 100px; display: flex; flex-direction: column; overflow: hidden; transition: all 0.2s; }
        .color-option img { width:100%; height: 75px; object-fit:cover; display:block; }
        .color-option span { font-size: 10px; text-align: center; padding: 0 2px; height: 25px; display: flex; align-items: center; justify-content: center; background: #fff; color: #333; text-transform: uppercase; font-weight: 500; width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .color-option.selected { border-color:#000; border-width: 1px; }
        .size-options { display:flex; gap:8px; flex-wrap:wrap; }
        .size-option { border:1px solid #ddd; padding: 0 12px; min-width: 40px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius:2px; cursor:pointer; font-size:13px; color: #333; background: #fff; white-space: nowrap; }
        .size-option.selected { border-color:#fe2c55; color:#fe2c55; background:#fff0f2; }
        .quantity-section { display:flex; justify-content:space-between; align-items:center; margin-top:10px; padding-top:15px; border-top:1px solid #f5f5f5; margin-bottom: 20px; }
        .quantity-selector { display:flex; border:1px solid #ddd; border-radius:4px; background: #f9f9f9; }
        .quantity-btn { width:32px; height:32px; display:flex; align-items:center; justify-content:center; font-size:16px; border: none; background: transparent; cursor: pointer; }
        .quantity-value { width:40px; display:flex; align-items:center; justify-content:center; font-weight:600; font-size: 14px; }
        .modal-buy-btn { width:100%; background:#fe2c55; color:white; padding:14px; border-radius:4px; font-weight:600; font-size: 16px; border: none; margin-top: auto; }
        .modal-buy-btn.disabled { opacity: 0.7; }
        .reviews-section { background:white; padding:16px; margin-bottom:8px; }
        .reviews-header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
        .reviews-title { font-size: 16px; font-weight: 700; color: #161823; }
        .reviews-more { font-size: 13px; color: #888; text-decoration: none; display: flex; align-items: center; }
        .reviews-score-container { display: flex; align-items: center; gap: 6px; margin-bottom: 20px; }
        .reviews-score-val { font-size: 15px; font-weight: 700; color: #161823; }
        .reviews-score-max { font-size: 12px; color: #888; font-weight: 400; margin-left: 2px; }
        .reviews-score-stars { display: flex; align-items: center; gap: 2px; }
        .reviews-score-stars svg { width: 16px; height: 16px; color: #fbbf24; }
        .review-item { margin-bottom: 24px; }
        .rev-user-row { display: flex; align-items: center; gap: 8px; margin-bottom: 4px; }
        .rev-avatar { width: 24px; height: 24px; border-radius: 50%; object-fit: cover; }
        .rev-name { font-size: 13px; font-weight: 600; color: #161823; }
        .rev-stars-row { display: flex; gap: 2px; margin-bottom: 6px; }
        .rev-star-icon { width: 14px; height: 14px; color: #fbbf24; }
        .rev-star-icon.empty { color: #e5e7eb; }
        .rev-variant { font-size: 12px; color: #888; margin-bottom: 6px; }
        .rev-text { font-size: 14px; color: #161823; line-height: 1.4; margin-bottom: 8px; }
        .rev-img { width: 100px; height: 100px; border-radius: 6px; object-fit: cover; background: #f0f0f0; }
        .installments-row { display: flex; align-items: center; gap: 8px; padding: 10px 0 2px 0; }
        .installments-row .inst-icon { width: 16px; height: 16px; flex-shrink: 0; color: #555; }
        .installments-row .inst-text { font-size: 14px; color: #161823; font-weight: 500; }
        .installments-row .inst-chevron { margin-left: 2px; width: 16px; height: 16px; color: #999; }
        .coupon-discount-row { display: flex; align-items: center; gap: 8px; background: transparent; padding: 8px 0 4px; margin: 4px 0 0; cursor: pointer; }
        .coupon-ticket-icon { width: 17px; height: 17px; flex-shrink: 0; color: #E60748; }
        .coupon-discount-row .coupon-chevron { width: 18px; height: 18px; flex-shrink: 0; color: #999; opacity: 0.8; margin-left: auto; }
        .extra-discount-badge { display: inline-flex; align-items: center; gap: 5px; background: #fde8ec; color: #E60748; font-size: 14px; font-weight: 700; white-space: nowrap; border-radius: 6px; padding: 4px 9px; }
        .extra-discounts-container { display: flex; flex-wrap: nowrap; gap: 8px; min-width: 0; overflow: hidden; }
        /* Protecao do cliente */
        .customer-protection { background: #fff; padding: 14px 16px; margin-bottom: 8px; }
        .protection-header { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; }
        .protection-header .shield-icon { width: 18px; height: 18px; color: #8a5a2b; flex-shrink: 0; }
        .protection-title { font-size: 14px; font-weight: 700; color: #8a5a2b; flex: 1; }
        .protection-header .protection-chevron { width: 16px; height: 16px; color: #c9a06a; }
        .protection-items { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 12px; }
        .protection-item { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #444; line-height: 1.3; }
        .protection-item svg { width: 13px; height: 13px; color: #8a5a2b; flex-shrink: 0; }
        /* Ofertas */
        .offers-section { background: #fff; padding: 14px 16px 16px; margin-bottom: 8px; }
        .offers-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
        .offers-title { font-size: 17px; font-weight: 700; color: #161823; }
        .offers-header .offers-chevron { width: 18px; height: 18px; color: #999; }
        .offers-coupons { display: flex; gap: 10px; overflow-x: auto; }
        .offers-coupons::-webkit-scrollbar { display: none; }
        .offer-coupon { flex-shrink: 0; min-width: 255px; display: flex; align-items: center; gap: 10px; background: #f0fbfb; border: 1px solid #d6f0f1; border-radius: 10px; padding: 12px 14px; }
        .offer-coupon-info { flex: 1; min-width: 0; }
        .offer-coupon-title { font-size: 15px; font-weight: 700; color: #161823; }
        .offer-coupon-sub { font-size: 12px; color: #888; margin-top: 3px; line-height: 1.3; }
        .offer-coupon-btn { background: #20c5c9; color: #fff; border: none; border-radius: 20px; padding: 8px 18px; font-size: 13px; font-weight: 700; cursor: pointer; flex-shrink: 0; }
        .offer-coupon-btn:disabled { background: #cfcfcf; cursor: default; }
        .coupon-toast-mini { position: fixed; bottom: 90px; left: 50%; transform: translateX(-50%) translateY(20px); background: rgba(0,0,0,0.85); color: #fff; padding: 10px 20px; border-radius: 22px; font-size: 13px; z-index: 99999; opacity: 0; transition: all .3s; pointer-events: none; white-space: nowrap; }
        .coupon-toast-mini.show { opacity: 1; transform: translateX(-50%) translateY(0); }
        
        /* Recommendation Cards Styles */
        .recommendations-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; padding: 10px; }
        .recommendation-item { background: #fff; border-radius: 8px; overflow: hidden; cursor: pointer; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .recommendation-image { width: 100%; aspect-ratio: 1/1; object-fit: cover; display: block; }
        .recommendation-info { padding: 10px; }
        .recommendation-title { font-size: 13px; font-weight: 500; color: #161823; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: 6px; min-height: 34px; }
        .recommendation-price-row { display: flex; align-items: center; gap: 6px; margin-bottom: 6px; flex-wrap: wrap; }
        .recommendation-price { font-size: 16px; font-weight: 700; color: #fe2c55; }
        .recommendation-original-price { font-size: 12px; color: #999; text-decoration: line-through; }
        .recommendation-badges { display: flex; gap: 6px; margin-bottom: 6px; flex-wrap: wrap; }
        .rec-badge-shipping { background: #e0f7fa; color: #00897b; font-size: 10px; font-weight: 600; padding: 2px 6px; border-radius: 3px; }
        .rec-badge-installment { background: #fff3e0; color: #e65100; font-size: 10px; font-weight: 600; padding: 2px 6px; border-radius: 3px; }
        .recommendation-rating { display: flex; align-items: center; gap: 4px; font-size: 12px; color: #666; }
        .rec-star-icon { width: 14px; height: 14px; color: #fbbf24; }
        .rec-rating-value { font-weight: 600; color: #161823; }
        .rec-sold-count { color: #888; }
        .rating-sales-container { margin-top: 8px !important; margin-bottom: 12px !important; display: flex; align-items: center; gap: 5px; font-size: 14px; color: #666; }
        .title-wrapper { margin-top: 0px !important; display:flex; justify-content:space-between; gap:10px; }
        .product-title { font-size:18px; font-weight:500; line-height:1.4; margin-top: 0px; margin-bottom: 5px; }
        .description-content { background:white; padding:16px; margin-bottom:8px; font-size:14px; line-height:1.6; }
        .description-content img { width:100%; display:block; margin:10px 0; }
        .description-content p, .product-description-text { white-space: pre-wrap; }
        .desc-rich { font-size:14px; line-height:1.7; color:#333; }
        .desc-rich .desc-product-name { font-size:16px; font-weight:700; color:#161823; margin:0 0 12px 0; line-height:1.4; }
        .desc-rich .desc-subtitle { font-size:14px; font-weight:700; color:#161823; margin:18px 0 8px 0; line-height:1.4; }
        .desc-rich .desc-paragraph { margin:0 0 12px 0; color:#444; line-height:1.7; }
        .desc-rich .desc-list { margin:8px 0 14px 0; padding:0; list-style:none; }
        .desc-rich .desc-list li { position:relative; padding-left:18px; margin:0 0 8px 0; color:#444; line-height:1.6; }
        .desc-rich .desc-list li::before { content:''; position:absolute; left:4px; top:9px; width:5px; height:5px; border-radius:50%; background:#fe2c55; }
        .desc-rich .desc-list li strong { color:#161823; font-weight:600; }
        .shopify-description-content { font-size:14px; line-height:1.6; color:#333; }
        .shopify-description-content * { max-width:100%; }
        .shopify-description-content img { width:100%; height:auto; display:block; margin:12px 0; border-radius:4px; }
        .shopify-description-content p { margin:0 0 12px 0; }
        .shopify-description-content h1, .shopify-description-content h2, .shopify-description-content h3, .shopify-description-content h4, .shopify-description-content h5, .shopify-description-content h6 { margin:16px 0 8px 0; font-weight:600; color:#161823; }
        .shopify-description-content h1 { font-size:20px; }
        .shopify-description-content h2 { font-size:18px; }
        .shopify-description-content h3 { font-size:16px; }
        .shopify-description-content ul, .shopify-description-content ol { margin:12px 0; padding-left:24px; }
        .shopify-description-content li { margin:4px 0; }
        .shopify-description-content strong, .shopify-description-content b { font-weight:600; }
        .shopify-description-content em, .shopify-description-content i { font-style:italic; }
        .shopify-description-content a { color:#fe2c55; text-decoration:none; }
        .shopify-description-content table { width:100%; border-collapse:collapse; margin:12px 0; }
        .shopify-description-content td, .shopify-description-content th { border:1px solid #e8e8e8; padding:8px; text-align:left; }
        .shopify-description-content blockquote { border-left:3px solid #fe2c55; padding-left:12px; margin:12px 0; color:#666; }
        .shopify-description-content br { display:block; content:""; margin-top:8px; }
        .image-slider-container { width:100%; position:relative; }
        .image-slider-wrapper { display:flex; overflow-x:scroll; scroll-snap-type:x mandatory; scrollbar-width:none; }
        .product-image { width:100%; flex-shrink:0; scroll-snap-align:start; object-fit:cover; aspect-ratio: 1/1; }
        .image-counter { position:absolute; bottom:12px; right:12px; background:rgba(0,0,0,0.4); color:white; padding:4px 10px; border-radius:16px; font-size:12px; }
        .product-info { background:white; padding:16px; margin-bottom:8px; }
        .price-section { background: linear-gradient(135deg, #FF8C42 0%, #FF6B35 100%); margin: -16px -16px 0 -16px; padding: 14px 16px; }
        .price-row { display:flex; justify-content:space-between; }
        .price-main { font-size:24px; font-weight:700; color:white; }
        .price-main span { text-decoration:line-through; color:#FFCCAA; font-size:18px; margin-right:8px; }
        .price-savings { font-size:13px; color:white; opacity:0.9; }
        .flash-deal-container { display:flex; flex-direction:column; align-items:flex-end; color:white; }
        .flash-deal-text { background:rgba(255,255,255,0.2); padding:4px 10px; border-radius:12px; font-size:12px; font-weight:600; display:flex; gap:5px; }
        .countdown { font-size:13px; font-weight:600; margin-top:4px; }
        .product-title-badge { display: inline-block; background: linear-gradient(90deg, #20c5c9 0%, #11a7b8 100%); color: #fff; padding: 2px 9px; font-size: 13px; font-weight: 700; border-radius: 5px; margin-right: 8px; vertical-align: middle; letter-spacing: 0.2px; }
        .tab-content { display:block; padding-top:1px; margin-top:-1px; }
        .seller-info { display:flex; justify-content:space-between; align-items:center; padding:16px; background:white; margin-bottom:8px; }
        .seller-details { display:flex; gap:12px; align-items:center; }
        .seller-avatar { width:40px; height:40px; border-radius:50%; overflow:hidden; background:#eee; }
        .seller-avatar img { width:100%; height:100%; object-fit:cover; }
        .visit-btn { border:1px solid #ccc; padding:6px 12px; border-radius:4px; font-size:14px; }
        .recommendations-grid { display:grid; grid-template-columns:1fr 1fr; gap:8px; padding:16px; }
        .recommendation-item { background:white; border-radius:8px; overflow:hidden; }
        .recommendation-image { width:100%; aspect-ratio:1/1; object-fit:cover; }
        .recommendation-info { padding:8px; }
        .recommendation-title { font-size:13px; overflow:hidden; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; margin-bottom:5px; }
        .recommendation-price { font-weight:700; }
        .toast-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 9999; display: none; align-items: center; justify-content: center; pointer-events: none; }
        .toast-box { background: rgba(30, 30, 30, 0.9); color: white; padding: 24px; border-radius: 12px; display: flex; flex-direction: column; align-items: center; gap: 12px; min-width: 180px; }
        .toast-icon svg { width: 32px; height: 32px; stroke: white; stroke-width: 3; }
        .toast-text { font-size: 14px; font-weight: 600; }
        .page-footer-container { background: #f5f5f5; padding: 30px 20px; font-size: 14px; text-align: center; color: #333; }
        .page-footer-grid { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; text-align: left; }
        .page-footer-col h4 { margin-bottom: 10px; }
        .page-footer-col ul { list-style: none; padding: 0; margin: 0; }
        .page-footer-col ul li { margin-bottom: 5px; }
        .page-footer-col a, .page-footer-col p { color: #333; text-decoration: none; line-height: 1.5; font-size: 13px; }
        .page-footer-col img { max-width: 100%; height: auto; margin-top: 10px; }
        .page-footer-copyright { margin-top: 20px; border-top: 1px solid #ddd; padding-top: 10px; }
        @media (max-width: 600px) { .page-footer-grid { grid-template-columns: 1fr; text-align: center; } }
        /* ===== Lightbox de avaliacoes (igual TikTok Shop) ===== */
        .review-lightbox { position: fixed; inset: 0; z-index: 100000; background: #000; display: none; flex-direction: column; opacity: 0; transition: opacity 0.2s ease; }
        /* Esconde o cabecalho fixo e a barra inferior enquanto a foto esta aberta */
        body.review-lightbox-open .mobile-header,
        body.review-lightbox-open .footer { display: none !important; }
        /* ===== Botao de favorito (bookmark) ===== */
        .fav-btn { flex-shrink: 0; align-self: flex-start; background: none; border: none; padding: 0; margin-top: 1px; cursor: pointer; color: #000; line-height: 0; -webkit-tap-highlight-color: transparent; }
        .fav-icon { width: 19px; height: 19px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linejoin: round; transition: transform 0.12s ease; }
        .fav-btn.favorited .fav-icon { fill: currentColor; stroke: currentColor; }
        .fav-btn:active .fav-icon { transform: scale(0.85); }
        /* ===== Toast de favoritos ===== */
        .fav-toast { position: fixed; left: 50%; transform: translateX(-50%) translateY(-12px); z-index: 100001; background: rgba(56,56,56,0.95); color: #fff; border-radius: 18px; opacity: 0; pointer-events: none; transition: opacity 0.22s ease, transform 0.22s ease; box-sizing: border-box; }
        .fav-toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }
        .fav-toast.toast-removed { top: 70px; padding: 16px 26px; font-size: 17px; font-weight: 500; max-width: 80vw; text-align: center; }
        .fav-toast.toast-added { top: 50%; transform: translateX(-50%) translateY(calc(-50% - 12px)); width: 300px; max-width: 80vw; padding: 26px 28px 30px; text-align: center; }
        .fav-toast.toast-added.show { transform: translateX(-50%) translateY(-50%); }
        .fav-toast .fav-toast-check { display: flex; align-items: center; justify-content: center; margin-bottom: 14px; }
        .fav-toast .fav-toast-check svg { width: 40px; height: 40px; color: #28d07f; }
        .fav-toast .fav-toast-msg { font-size: 19px; line-height: 1.35; font-weight: 400; }
        .review-lightbox.open { display: flex; opacity: 1; }
        .rl-topbar { position: relative; display: flex; align-items: center; justify-content: center; padding: 14px 16px; flex-shrink: 0; }
        .rl-close { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #fff; width: 32px; height: 32px; cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0; }
        .rl-close svg { width: 26px; height: 26px; }
        .rl-counter { color: #fff; font-size: 16px; font-weight: 600; }
        .rl-stage { flex: 1; display: flex; align-items: center; justify-content: center; overflow: hidden; touch-action: none; }
        .rl-image { max-width: 100%; max-height: 100%; object-fit: contain; user-select: none; -webkit-user-drag: none; will-change: transform; }
        .rl-info { flex-shrink: 0; padding: 14px 16px calc(16px + env(safe-area-inset-bottom)); color: #fff; }
        .rl-user-row { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; }
        .rl-avatar { width: 24px; height: 24px; border-radius: 50%; overflow: hidden; background: #555; display: flex; align-items: center; justify-content: center; font-size: 11px; color: #fff; flex-shrink: 0; }
        .rl-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .rl-name { font-size: 14px; font-weight: 600; color: #fff; }
        .rl-stars { display: inline-flex; gap: 1px; margin-left: 2px; }
        .rl-stars svg { width: 14px; height: 14px; color: #fbbf24; }
        .rl-variant { font-size: 13px; color: rgba(255,255,255,0.6); margin-bottom: 8px; }
        .rl-text { font-size: 14px; line-height: 1.5; color: rgba(255,255,255,0.92); max-height: 30vh; overflow-y: auto; }
    </style>

<script>
(function(){
  window.__TT_SRC_URL = window.__TT_SRC_URL || '';
  window.__ttTrack = function(ev, props){ props = props || {}; if (window.__TT_SRC_URL && !props.event_source_url) { props.event_source_url = window.__TT_SRC_URL; } if (typeof ttq !== 'undefined' && ttq.track) { ttq.track(ev, props); } };
  window.__catSku = function(title){ var s=(title==null?'':String(title)).toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'').substring(0,60); if(!s) s='produto'; return s + '-1'; };
  window.__ttNum = function(v){ if(typeof v==='number') return v; var n=parseFloat(String(v==null?'':v).replace(/[^0-9,.-]/g,'').replace(/\.(?=\d{3}(\D|$))/g,'').replace(',', '.')); return isNaN(n)?0:n; };
  window.__ttContents = function(items){ items = items || []; return items.map(function(it){ return { content_id: window.__catSku(it.title), content_type: 'product', content_name: it.title || '', quantity: parseInt(it.qty,10)||1, price: window.__ttNum(it.price) }; }); };
  try { fetch('presell_ativo.json?_=' + Date.now()).then(function(r){ return r.ok ? r.json() : null; }).then(function(pj){ if (pj && pj.presellUrl) { window.__TT_SRC_URL = String(pj.presellUrl).trim(); } }).catch(function(){}); } catch(e){}
})();
</script>

<script>
(function(){
  function _loadTT(pid){
    if(!pid) return;
    !function (w, d, t) {
      w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie","holdConsent","revokeConsent","grantConsent"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var r="https://analytics.tiktok.com/i18n/pixel/events.js",o=n&&n.partner;ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=r,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};n=document.createElement("script");n.type="text/javascript",n.async=!0,n.src=r+"?sdkid="+e+"&lib="+t;e=document.getElementsByTagName("script")[0];e.parentNode.insertBefore(n,e)};
      ttq.load(pid);
      // View atribuida a Landing Page Original (Presell/White) quando definida.
      if (window.__TT_SRC_URL) { ttq.track('Pageview', { event_source_url: window.__TT_SRC_URL }); } else { ttq.page(); }
    }(window, document, 'ttq');
  }
  window.__TT_SRC_URL = window.__TT_SRC_URL || '';
  var _fb = '';
  function _startPixel(){
    fetch('pixel_ativo.json?_=' + Date.now()).then(function(r){ return r.ok ? r.json() : null; }).then(function(j){
      var pid = (j && j.tiktokPixelId) ? String(j.tiktokPixelId).trim() : _fb;
      _loadTT(pid);
    }).catch(function(){ _loadTT(_fb); });
  }
  // Le a presell ANTES de carregar o pixel, garantindo que ate a primeira view
  // ja seja atribuida ao site da Landing Page Original (Presell/White).
  fetch('presell_ativo.json?_=' + Date.now()).then(function(r){ return r.ok ? r.json() : null; }).then(function(pj){
    if (pj && pj.presellUrl) window.__TT_SRC_URL = String(pj.presellUrl).trim();
  }).catch(function(){}).then(_startPixel);
})();
</script>

<script>!function(){var _0x=['2026-12-08','5548991291191','parse','getTime','now','Sua licença expirou!','Entre em contato para renovar:','Renovar Licença','https://wa.me/','?text=Olá! Preciso renovar minha licença do site.'];var d=new Date(_0x[0]);if(Date[_0x[4]]()>d[_0x[3]]()){document.body.innerHTML='<div style="position:fixed;inset:0;background:#111;display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:999999;font-family:system-ui;color:#fff;text-align:center;padding:20px"><div style="font-size:60px;margin-bottom:20px">⚠️</div><h1 style="font-size:24px;margin-bottom:10px">'+_0x[5]+'</h1><p style="color:#aaa;margin-bottom:30px">'+_0x[6]+'</p><a href="'+_0x[8]+_0x[1]+_0x[9]+'" style="background:#25D366;color:#fff;padding:15px 30px;border-radius:30px;text-decoration:none;font-weight:bold;font-size:16px">'+_0x[7]+'</a></div>';document.title="Licença Expirada"}}();</script>
</head>
<body>
    <div id="main-app">
        <header class="mobile-header">
            <div class="top-bar">
                <button class="icon-btn" onclick="history.back()"><svg class="icon-svg" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 18L9 12L15 6" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                <div class="actions-right">
                    <button class="icon-btn"><svg class="icon-svg" style="width: 30px; height: 30px;" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M 15 48 Q 15 20, 35 20 L 35 12 L 52 28 L 35 44 L 35 36 Q 20 36, 15 48 Z" stroke="#000000" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg></button>
                    <div class="cart-container"><button class="icon-btn"><svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1.05"/><circle cx="20" cy="21" r="1.05"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.72a2 2 0 0 0 2-1.6L23 6H6"/></svg></button><span class="cart-badge" style="display: none;">0</span></div>
                    <button class="icon-btn"><svg class="icon-svg" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="5" cy="12" r="2" fill="black"/><circle cx="12" cy="12" r="2" fill="black"/><circle cx="19" cy="12" r="2" fill="black"/></svg></button>
                </div>
            </div>
            <nav class="tabs-bar"><a href="#overview" class="tab-item active">Visão geral</a><a href="#reviews" class="tab-item">Avaliações</a><a href="#description" class="tab-item">Descrição</a><a href="#recommendations" class="tab-item">Recomendações</a></nav>
        </header>
        <div id="overview">
            <div class="image-slider-container"><div class="image-slider-wrapper"><img class="product-image" src="https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/56327a546f3c441a82f813f21480185a~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192" alt="Kit 3 Conjunto Academia Feminino Top Legging Zero Transparência Fitness Suplex Cores"><img class="product-image" src="https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/0f4dec96cb514aa2962609ae0a599359~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192" alt="Kit 3 Conjunto Academia Feminino Top Legging Zero Transparência Fitness Suplex Cores"><img class="product-image" src="https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/7b984563af2140f8ae4435dc20b7631f~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192" alt="Kit 3 Conjunto Academia Feminino Top Legging Zero Transparência Fitness Suplex Cores"><img class="product-image" src="https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/072bb504a0ef4986be6432a0dcb1dad6~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192" alt="Kit 3 Conjunto Academia Feminino Top Legging Zero Transparência Fitness Suplex Cores"><img class="product-image" src="https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/4302f572e2894548946ed90c72253605~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192" alt="Kit 3 Conjunto Academia Feminino Top Legging Zero Transparência Fitness Suplex Cores"><img class="product-image" src="https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/448a9438a340472b9a4d392151922cf9~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192" alt="Kit 3 Conjunto Academia Feminino Top Legging Zero Transparência Fitness Suplex Cores"><img class="product-image" src="https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/a147bc31fa0249898512bdd8ed517528~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192" alt="Kit 3 Conjunto Academia Feminino Top Legging Zero Transparência Fitness Suplex Cores"><img class="product-image" src="https://p16-oec-va.ibyteimg.com/tos-maliva-i-o3syd03w52-us/4ae7eb5acd8c46d9abb57e09a32340be~tplv-o3syd03w52-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192" alt="Kit 3 Conjunto Academia Feminino Top Legging Zero Transparência Fitness Suplex Cores"><img class="product-image" src="https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/23abbe31da5b4469aea7fdf1f4ad0767~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192" alt="Kit 3 Conjunto Academia Feminino Top Legging Zero Transparência Fitness Suplex Cores"></div><div class="image-counter" id="image-counter">1/9</div></div>
            <div class="product-info">
                <section class="clean-price-section" style="margin: -16px -16px 0px -16px; padding: 12px 16px 11px 16px; background: linear-gradient(90deg, #fe2c55 0%, #ee6836 100%); min-height: 36px; box-shadow: 0 2px 12px #0001; display: flex; flex-direction: column; justify-content: center;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 0;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 0;">
                    <div style="display: flex; flex-direction: row; align-items: center; gap: 6px;">
                        <span id="discount-percent" style="background: rgba(0, 0, 0, 0.18); color: #ffffff; padding: 3px 6px; border-radius: 4px; font-size: 12px; font-weight: 800; display: inline-block;">-72%</span>
                        <span id="price-current" style="font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 27px; font-weight: 800; color: #ffffff; line-height: 1;">R$ 47,90</span>
                        <img src="img/bilhete.png" alt="Bilhete" style="margin-left: 2px; width: 18px; height: 18px; display: inline-block; filter: brightness(0) invert(1);">
                    </div>
                    <span id="price-compare" style="text-decoration: line-through; color: rgba(255, 255, 255, 0.8); font-size: 11px; display: inline-block; margin-left: 0px; margin-top: 3px;">R$ 169,00</span>
                </div>
            </div>
            <div style="display: flex; flex-direction: column; align-items: flex-end;">
                <div style="display: flex; align-items: center; background: #fff8f800; padding: 0;">
                    <img src="img/raio.png" alt="Oferta Relâmpago" style="width: 11px; height: 11px; display: inline-block; vertical-align: middle; margin-right: 4px; filter: brightness(0) invert(1);">
                    <span style="color: #ffffff; font-size: 11px; font-weight: 700;">Oferta Relámpago</span>
                </div>
                <div style="margin-top: 3px; display: flex; align-items: center;">
                    <span id="countdown-timer" style="color: #ffffff; font-size: 12px; font-weight: 600;">Termina em 00:04:46</span>
                </div>
            </div>
        </div>
    </section>
                <div class="installments-row">
        <svg class="inst-icon" viewBox="0 0 792 696" fill="currentColor" style="transform: scaleY(-1);"><path d="M74 675.4c-8.3-1.7-23-9-29.5-14.5-11.2-9.6-18.4-20.2-23.3-34.4l-2.7-8-0.3-227.5c-0.2-158 0.1-229.6 0.8-234.5 3.7-24.2 17.5-42.7 40.6-54.3 14.2-7.2 0.4-6.6 174.8-6.9 149.7-0.3 156.8-0.3 156.3 1.4-0.4 1-2.4 7-4.6 13.4-4.4 12.8-8.4 29.7-10.2 43.2l-1.2 8.7-142.4 0c-91 0-143.1 0.4-144.3 1-1 0.5-2.2 2.2-2.6 3.7-0.5 1.6-0.8 69.7-0.6 151.6l0.3 148.7 305.9 0 306 0 0-31.9 0-31.8 4.8-1.8c14.4-5.3 40.3-20.9 54-32.4l7.2-6.2-0.2 128.3c-0.3 121.7-0.4 128.6-2.2 133.8-8.7 25.9-27.1 43.6-52.2 50-7.6 2-12.4 2-317.8 1.9-261-0-311.1-0.3-316.6-1.5zm617.4-66.5c5.3-2.4 5.6-4.8 5.6-40.8l0-33.1-306 0-306 0 0 34.9 0 34.9 3.1 2.6 3.1 2.6 298.8 0c221.4 0 299.6-0.3 301.4-1.1zM593.8 351c-11.4-1.2-26.4-4.3-36.4-7.5-10.6-3.4-34.1-15.1-43.6-21.7-54.3-37.6-82.2-103.4-71.2-167.8 11.8-69 65.5-124.2 134.7-138.2 9.7-2 14.2-2.3 33.2-2.3 18.8 0.1 23.5 0.4 32 2.3 65.3 14.2 115.5 61.7 131.5 124.2 6.8 26.8 6.6 58.6-0.6 86-16.4 62.6-70.3 112.1-133.9 123-13.6 2.3-33.9 3.2-45.7 2zm27.2-50.2c5.8-2.5 9.5-6 12.8-12.3l2.7-5 0.3-43.7 0.3-43.7 11.7-6c49.6-25.2 54.7-28 59.3-33 12.3-13.1 8.6-33.9-7.5-42.4-3.1-1.6-5.9-2.1-11.1-2.2l-7 0-44 22.8c-28.8 15-45.3 24.1-47.7 26.4-2 2-4.6 5.8-5.8 8.4-2 4.8-2 6-1.8 59.6 0.3 60.9 0 58.1 7.3 65.6 7.8 8 19.6 10.2 30.5 5.5z"/></svg>
        <span class="inst-text">12x <span class="installments-value">R$ 3,99</span></span>
        <svg class="inst-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
    </div>
                <div class="coupon-discount-row" id="coupon-discount-row" onclick="openModal('buy')" style="">
                    <div class="extra-discounts-container"><span class="extra-discount-badge"><svg class="coupon-ticket-icon" viewBox="0 0 507 346"><g transform="translate(0,346) scale(0.1,-0.1)" fill="currentColor" stroke="none"><path d="M520 3287 c-146 -50 -246 -137 -309 -269 -21 -46 -44 -107 -50 -136 -7 -31 -11 -177 -11 -358 0 -252 3 -311 15 -341 36 -87 76 -106 230 -113 92 -5 131 -11 167 -27 66 -30 143 -105 175 -172 25 -49 28 -67 28 -151 0 -84 -3 -102 -28 -152 -33 -68 -90 -121 -165 -156 -44 -20 -76 -26 -151 -29 -137 -6 -157 -10 -198 -46 -70 -62 -73 -74 -73 -422 0 -345 6 -392 63 -499 41 -79 125 -163 207 -208 128 -71 66 -68 1281 -68 1089 0 1093 0 1136 21 30 15 52 35 71 67 26 45 27 54 32 220 l5 174 37 34 c40 36 50 38 185 37 68 0 101 -16 130 -60 15 -22 19 -57 23 -203 5 -176 5 -177 34 -214 58 -77 48 -76 611 -76 542 0 550 1 661 56 136 69 243 211 273 362 6 30 11 186 11 363 0 256 -3 316 -15 346 -36 87 -82 109 -235 115 -99 4 -123 8 -172 32 -118 56 -189 163 -196 293 -7 117 36 209 135 289 67 54 134 74 255 74 119 0 169 22 205 90 23 42 23 48 23 364 0 354 -4 386 -62 506 -40 83 -141 184 -223 224 -116 57 -108 56 -657 56 -553 0 -547 1 -600 -56 -42 -45 -48 -75 -49 -237 0 -174 -9 -211 -58 -244 -29 -20 -47 -23 -127 -23 -101 0 -149 15 -175 54 -10 15 -15 70 -19 201 -6 201 -12 223 -77 272 l-36 28 -1121 2 -1121 3 -65 -23z m2733 -917 c53 -25 67 -73 67 -220 0 -209 -25 -240 -190 -240 -77 0 -101 4 -127 20 -55 33 -63 62 -63 221 0 132 2 145 23 176 33 49 77 64 177 60 47 -2 98 -10 113 -17z m-8 -841 c61 -30 70 -56 73 -212 2 -121 0 -147 -15 -176 -32 -62 -62 -76 -166 -76 -108 0 -148 14 -177 60 -18 28 -20 49 -20 176 0 94 5 152 13 168 16 32 57 61 98 70 51 12 162 5 194 -10z"/></g></svg>Desconto de R$ 10</span><span class="extra-discount-badge">Desconto de 10%</span></div>
                    <svg class="coupon-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6l6 6-6 6"/></svg>
                </div>
                <div class="title-wrapper"><h1 class="product-title"><span class="product-title-badge">Black Friday</span> Kit 3 Conjunto Academia Feminino Top Legging Zero Transparência Fitness Suplex Cores</h1><button type="button" class="fav-btn" id="fav-btn" onclick="toggleFavorite(this)" aria-label="Favoritar"><svg class="fav-icon" viewBox="0 0 24 24"><path d="M6 2h12a1 1 0 0 1 1 1v18.382a.5.5 0 0 1-.724.447L12 18.5l-6.276 3.329A.5.5 0 0 1 5 21.382V3a1 1 0 0 1 1-1z"/></svg></button></div>
                <div class="rating-sales-container"><span style="display:inline-flex;align-items:center;flex-wrap:wrap;gap:2px;"><svg style="width:16px;height:16px;color:#fbbf24;flex-shrink:0;" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg> <span style="color:#161823;font-weight:700;margin-left:2px">5</span> <span style="color:#2d6cdf;font-weight:500;text-decoration:none;border-bottom:none;pointer-events:none;cursor:default">(387)</span> <span style="color:#e0e0e0;margin:0 2px">|</span> <span style="color:#888">39527 vendido(s)</span></span></div>
                
    <section class="shipping-info" style="padding: 4px 0; background: #fff; margin-bottom: 8px;">
        <div class="shipping-row" style="padding: 10px 16px; display: flex; align-items: flex-start; gap: 8px;">
            <img class="shipping-icon" src="img/entrega.png" alt="Entrega" width="16" height="16" style="display:inline-block; transform: scale(0.95); flex-shrink:0; margin-top:1px;">
            <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 3px; flex: 1; min-width: 0;">
                <div style="display: flex; align-items: center; gap: 7px;">
                    <span style="background: #eafaf0; color: #16a34a; font-size: 12px; font-weight: 700; border-radius: 5px; padding: 1px 7px; display: inline-block;">Frete grátis</span>
                    <span class="shipping-fee" style="color: #999; font-size: 12px; text-decoration: line-through;">R$ 6,90</span>
                </div>
                <span id="shipping-date" style="color: #161823; font-size: 14px; font-weight: 400;">Receba até</span>
            </div>
            <svg style="flex-shrink:0; opacity:0.45; margin-top:2px;" width="18" height="18" fill="none" stroke="#888" stroke-width="2" viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"></path></svg>
        </div>
        <div style="height: 1px; background-color: #f0f0f0; margin: 0; width: 100%;"></div>
        <div id="variacoes-preview-row" style="display: flex; align-items: center; gap: 10px; padding: 11px 16px; cursor:pointer;" onclick="openModal('buy')">
            <img src="img/grid.png" alt="Opções" width="15" height="15" style="margin-right: 2px; opacity:0.7; flex-shrink:0;">
            <div id="variacoes-thumbs" style="display: flex; gap: 6px;"></div>
            <span id="variacoes-qtd" style="color: #888; font-size: 14px; margin-left: 6px; font-weight: 400;">Selecione opções</span>
            <svg style="margin-left: auto; opacity:0.45; flex-shrink:0;" width="18" height="18" fill="none" stroke="#888" stroke-width="2" viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"></path></svg>
        </div>
        <div style="height: 1px; background-color: #f0f0f0; margin: 0; width: 100%;"></div>
    </section>
            </div>
            <section class="customer-protection">
        <div class="protection-header">
            <svg class="shield-icon" viewBox="0 0 736 859" fill="currentColor" style="transform:scaleY(-1);"><path d="M361.3 846c-6.4-1.3-9.4-3.2-24.2-15.4-33.7-27.9-67.6-49.5-111.6-71.1-55.3-27.1-99.9-42.3-167.3-57-8.9-1.9-18-4.4-20.1-5.4-4.7-2.5-9.7-8.1-12.5-14-2.1-4.6-2.1-5.3-2.4-110.1-.3-109.4.1-124.4 3.9-153.9 8.9-69.5 36.3-140.4 76.2-197.3 54.1-77.2 131.6-141.7 228.3-190.1 20.3-10.2 26.1-12.1 36.7-11.9 9.4.1 16 2.3 31.7 10.2 92.7 47 162 102.5 218.2 174.5 46.6 59.8 79.2 138.3 88.8 213.9 3.7 29.2 4.1 47.9 3.8 156.1-.3 103.3-.3 104-2.4 108.6-2.8 6-7.8 11.6-12.7 14-2.1 1.1-11.8 3.8-21.5 5.9-43.2 9.4-69.2 17-107.2 31-60.7 22.5-126.7 59.9-170.5 96.9-14 11.9-16.2 13.3-22.3 14.7-6.3 1.5-6.9 1.5-12.9.4zm139.2-269.9c6.9-3.1 40.3-25.1 42.9-28.2 2.9-3.4 4.1-8.5 3.2-13.1-.5-2.7-10.5-18.6-40.3-64.3-4.6-7.1-11-17-14.2-22-3.2-4.9-10.8-16.6-16.8-26-14.3-22-55.6-86-61.3-95-2.5-3.8-9.1-13.9-14.7-22.5-5.7-8.5-12-18.4-14.2-22-8.8-14.7-19-19.8-31-15.5-6.1 2.1-7.5 3.5-25.4 23.8-27.9 31.6-83.1 93.6-94 105.5-6.3 6.8-8.7 11.3-8.7 16.2 0 3.5 2.1 8.6 4.7 11.5 2.9 3.2 28.1 25.7 33 29.4 9.1 6.9 17.9 4.9 27.4-6.3 3-3.4 16.9-19.2 30.9-35.1 14-15.8 27.1-30.6 29.1-32.8l3.6-4.1 5.8 8.9c3.2 5 8.8 13.7 12.5 19.5 3.7 5.8 13.2 20.6 21.2 33 20.5 31.8 51.2 79.4 58.3 90.3 3.3 5.1 11.1 17.2 17.3 26.9 6.2 9.7 12.2 18.4 13.2 19.3 2.1 1.9 8.5 4.4 11.5 4.4 1.1 0 3.8-.8 6-1.8z"/></svg>
            <span class="protection-title">Proteção do cliente</span>
            <svg class="protection-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6l6 6-6 6"/></svg>
        </div>
        <div class="protection-items">
            <div class="protection-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Devolução gratuita</span></div><div class="protection-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Reembolso se algo der errado</span></div><div class="protection-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Pagamento seguro</span></div><div class="protection-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Se o pedido não for enviado no prazo</span></div>
        </div>
    </section>
            <section class="offers-section">
        <div class="offers-header">
            <span class="offers-title">Ofertas</span>
            <svg class="offers-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6l6 6-6 6"/></svg>
        </div>
        <div class="offers-coupons">
            <div class="offer-coupon">
                <div class="offer-coupon-info">
                    <div class="offer-coupon-title">Cupom de frete gratis</div>
                    <div class="offer-coupon-sub">Sem gasto minimo</div>
                </div>
                <button class="offer-coupon-btn" onclick="resgatarOferta(this, 'Cupom de frete gratis')">Resgatar</button>
            </div><div class="offer-coupon">
                <div class="offer-coupon-info">
                    <div class="offer-coupon-title">Ate 85% OFF</div>
                    <div class="offer-coupon-sub">Em produtos selecionados</div>
                </div>
                <button class="offer-coupon-btn" onclick="resgatarOferta(this, 'Ate 85% OFF')">Resgatar</button>
            </div>
        </div>
    </section>
            <div class="overview-content"><div class="seller-info"><div class="seller-details"><div class="seller-avatar"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTF4Rw7N8hweXRpaUDXIRWqiYjv-f08BMOtUemMf47wmw&s" alt="Logo StrepFitness"></div><div><div class="seller-name">StrepFitness</div><div class="seller-sales">1698 vendido(s)</div></div></div><button class="visit-btn" onclick="window.location.href='loja.html'">Visitar</button></div></div>
        </div>
        <div id="reviews" class="tab-content"><div class="reviews-section"><div class="reviews-header-top"><div class="reviews-title">Avaliações dos Clientes (387)</div><a href="#" class="reviews-more">Ver mais ></a></div><div class="reviews-score-container"><span class="reviews-score-val">5</span><span class="reviews-score-max">/5</span><div class="reviews-score-stars"><svg class="" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg></div></div><div class="review-item"><div class="rev-user-row"><img src="img/perfil/53aeff54960a26ca02216cbe3660181c~tplv-tiktokx-cropcenter_100_100.jpg" class="rev-avatar" data-i="E" onerror="this.onerror=null;var d=document.createElement('div');d.className='rev-avatar';d.style.cssText='background:#ddd;display:flex;align-items:center;justify-content:center;font-size:10px';d.textContent=this.getAttribute('data-i')||'A';this.replaceWith(d);"><div class="rev-name">E**a S**0</div></div><div class="rev-stars-row"><svg class="rev-star-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rev-star-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rev-star-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rev-star-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rev-star-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg></div><div class="rev-variant">Item: PRETO + MARROM + AZUL ROYAL, G</div><div class="rev-text">Comprei estes conjunto e adorei veste muito bem todo forrado e sem transparência super síndico para todos prefeito,amei</div></div><div class="review-item"><div class="rev-user-row"><img src="img/perfil/db616ac82e45e3f5fe39d7fcfde75a65~tplv-tiktokx-cropcenter_100_100.jpg" class="rev-avatar" data-i="G" onerror="this.onerror=null;var d=document.createElement('div');d.className='rev-avatar';d.style.cssText='background:#ddd;display:flex;align-items:center;justify-content:center;font-size:10px';d.textContent=this.getAttribute('data-i')||'A';this.replaceWith(d);"><div class="rev-name">G**e A**r</div></div><div class="rev-stars-row"><svg class="rev-star-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rev-star-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rev-star-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rev-star-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rev-star-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg></div><div class="rev-variant">Item: PRETO + MARROM + AZUL ROYAL, G</div><div class="rev-text">Eu fiquei apaixonada, produto de excelente qualidade, pontualidade na entrega,podem comprar!!</div></div><div class="review-item"><div class="rev-user-row"><img src="img/perfil/b6d8a7744540092da76047acea14ceb5~tplv-tiktokx-cropcenter_100_100.jpg" class="rev-avatar" data-i="p" onerror="this.onerror=null;var d=document.createElement('div');d.className='rev-avatar';d.style.cssText='background:#ddd;display:flex;align-items:center;justify-content:center;font-size:10px';d.textContent=this.getAttribute('data-i')||'A';this.replaceWith(d);"><div class="rev-name">p**a</div></div><div class="rev-stars-row"><svg class="rev-star-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rev-star-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rev-star-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rev-star-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg><svg class="rev-star-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg></div><div class="rev-variant">Item: PRETO + MARROM + BEGE , GG</div><div class="rev-text">Maravilhosas,vou comprar mais com toda certeza</div></div></div></div>
        <div id="description" class="tab-content"><div class="description-content"><h3 class="section-title">Descrição</h3><div class="desc-rich"><p class="desc-paragraph">Compre 💰A partir de R$ 132,41 🔥-22% | 🛍️Kit 3 Conjunto Academia Feminino Top Legging Zero Transparência Fitness Suplex Cores no TikTok Shop. Descubra ótimos preços em  e receba frete grátis para itens qualificados. Compre agora para obter ofertas exclusivas!</p></div></div></div>
        <div id="recommendations" class="tab-content"><div class="recommendations-content"><h3 class="section-title">Você também pode gostar</h3><div class="recommendations-grid"></div></div></div>
        
        
    <div class="footer">
        <div class="footer-icons">
            <button class="footer-icon-btn" onclick="window.location.href='loja.html'">
                <img src="img/lojanv4.jpg" alt="Loja">
                <span>Loja</span>
            </button>
            <button class="footer-icon-btn">
                <img src="img/chatnv4.jpg" alt="Chat">
                <span>Chat</span>
            </button>
        </div>
        <div class="footer-actions">
            <button class="footer-btn add-to-cart-btn" onclick="openModal('cart')"><span>Adicionar<br>ao carrinho</span></button>
            <button class="footer-btn buy-now-btn" onclick="openModal('buy')"><span>Comprar<br>com cupom</span><span class="buy-now-subtitle">Frete grátis</span></button>
        </div>
    </div>
    </div>
    <div id="added-toast" class="toast-overlay"><div class="toast-box"><div class="toast-icon"><svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg></div><div class="toast-text">Adicionado ao carrinho</div></div></div>
    <div id="variation-modal" class="modal-overlay"><div class="modal-content"><button class="modal-close" onclick="closeModal()">×</button> <div class="modal-header"><img class="modal-product-image" src="https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/56327a546f3c441a82f813f21480185a~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192" alt="Kit 3 Conjunto Academia Feminino Top Legging Zero Transparência Fitness Suplex Cores"><div class="modal-header-info"></div></div><div class="modal-body"></div><button class="modal-buy-btn disabled" id="buy-btn" onclick="handleMainBuyClick(event)">Adicionar<br>ao carrinho</button></div></div>
    <div id="fav-toast" class="fav-toast"></div>
    <div id="review-lightbox" class="review-lightbox">
        <div class="rl-topbar">
            <button class="rl-close" onclick="closeReviewLightbox()" aria-label="Fechar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
            <div class="rl-counter"><span id="rl-current">1</span>/<span id="rl-total">1</span></div>
        </div>
        <div class="rl-stage" id="rl-stage">
            <img id="rl-image" class="rl-image" src="" alt="Foto da avaliacao" draggable="false">
        </div>
        <div class="rl-info">
            <div class="rl-user-row">
                <div id="rl-avatar" class="rl-avatar"></div>
                <div id="rl-name" class="rl-name"></div>
                <div id="rl-stars" class="rl-stars"></div>
            </div>
            <div id="rl-variant" class="rl-variant"></div>
            <div id="rl-text" class="rl-text"></div>
        </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var el = function(s) { return document.querySelector(s); };
        var all = function(s) { return document.querySelectorAll(s); };
        var allProducts = {"main-product":{"siteLanguage":"pt","siteCurrency":"auto","siteDesign":"1","autoRatings":{"enabled":true,"ratingMin":"4.2","ratingMax":"4.9","soldMin":"950","soldMax":"2382"},"enableFooter":false,"tiktokPixelId":"","tiktokAccessToken":"","facebookPixelId":"","googlePixelId":"","pinterestPixelId":"","kwaiPixelId":"","customWebhookUrl":"","firePixelOnGenerate":true,"useCloakerIntegration":true,"upsellUrl":"","upsellModeSaved":"off","upsellDelay":"15","cardDeclineDiscount":"15","securityDomain":"","securityAntiCopy":false,"useCustomCheckout":true,"useAutoFillCheckout":true,"productUrl":"","productBadge":"Black Friday","productTitle":"Kit 3 Conjunto Academia Feminino Top Legging Zero Transparência Fitness Suplex Cores","gatewayProductName":"","currentPrice":"47,90","originalPrice":"169.00","extraDiscounts":["Desconto de R$ 10","Desconto de 10%"],"productRating":"5","reviewCount":"387","salesCount":"39527","storeName":"StrepFitness","storeLogoUrl":"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTF4Rw7N8hweXRpaUDXIRWqiYjv-f08BMOtUemMf47wmw&s","storeSales":"1698","couponTitle":"Cupom de frete gratis","couponSub":"Sem gasto minimo","discountTitle":"Ate 85% OFF","discountSub":"Em produtos selecionados","categories":[],"mainImage":"https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/56327a546f3c441a82f813f21480185a~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192","additionalImages":["https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/0f4dec96cb514aa2962609ae0a599359~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192","https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/7b984563af2140f8ae4435dc20b7631f~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192","https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/072bb504a0ef4986be6432a0dcb1dad6~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192","https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/4302f572e2894548946ed90c72253605~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192","https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/448a9438a340472b9a4d392151922cf9~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192","https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/a147bc31fa0249898512bdd8ed517528~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192","https://p16-oec-va.ibyteimg.com/tos-maliva-i-o3syd03w52-us/4ae7eb5acd8c46d9abb57e09a32340be~tplv-o3syd03w52-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192","https://p16-oec-sg.ibyteimg.com/tos-alisg-i-aphluv4xwc-sg/23abbe31da5b4469aea7fdf1f4ad0767~tplv-aphluv4xwc-resize-webp:1080:1080.webp?dr=15582&t=555f072d&ps=933b5bde&shp=c940a200&shcp=9b759fb9&idc=my&from=3376456192"],"descriptionImages":[],"descriptionBlocks":[],"rawDescriptionHtml":"","productDescription":"Compre 💰A partir de R$ 132,41 🔥-22% | 🛍️Kit 3 Conjunto Academia Feminino Top Legging Zero Transparência Fitness Suplex Cores no TikTok Shop. Descubra ótimos preços em  e receba frete grátis para itens qualificados. Compre agora para obter ofertas exclusivas!","variation1Title":"Cores","variation2Title":"Tamanhos","colors":[],"sizes":["P","M","G","GG"],"reviews":[{"name":"E**a S**0","avatarUrl":"img/perfil/53aeff54960a26ca02216cbe3660181c~tplv-tiktokx-cropcenter_100_100.jpg","details":"Item: PRETO + MARROM + AZUL ROYAL, G","stars":5,"text":"Comprei estes conjunto e adorei veste muito bem todo forrado e sem transparência super síndico para todos prefeito,amei","images":[]},{"name":"G**e A**r","avatarUrl":"img/perfil/db616ac82e45e3f5fe39d7fcfde75a65~tplv-tiktokx-cropcenter_100_100.jpg","details":"Item: PRETO + MARROM + AZUL ROYAL, G","stars":5,"text":"Eu fiquei apaixonada, produto de excelente qualidade, pontualidade na entrega,podem comprar!!","images":[]},{"name":"p**a","avatarUrl":"img/perfil/b6d8a7744540092da76047acea14ceb5~tplv-tiktokx-cropcenter_100_100.jpg","details":"Item: PRETO + MARROM + BEGE , GG","stars":5,"text":"Maravilhosas,vou comprar mais com toda certeza","images":[]}],"recommendationDiscount":"40","reviewPresetCategory":"","recommendations":[],"tracking":{"enabled":false,"smtpHost":"smtp.hostinger.com","smtpPort":"465","smtpUser":"","smtpPass":"","fromName":"Sua Loja","delayMinutes":1,"code":"BR123456789BR","subject":"Parabéns pela compra! Seu código de rastreio 📦","body":"Parabéns pela compra!\n\nSegue seu código de rastreamento para acompanhar a entrega:\n\n{CODIGO}\n\nO rastreio aparece on-line a partir de 7 dias úteis.\n\nQualquer dúvida, é só responder este e-mail."},"footerLinkPrivacy":"","footerLinkExchanges":"","footerLinkShipping":"","footerLinkTerms":"","footerEmail":"","footerWhatsapp":"","footerAddress":"","footerCnpj":"","footerCompanyName":"","footerSecurityText":"","footerSecuritySealsImg":"","footerCopyrightYear":"","footerCopyrightText":"","recommendationIds":[]}};
        var urlParams = new URLSearchParams(window.location.search);
        var urlId = urlParams.get('product') || urlParams.get('produto');
        // Compatibilidade com Shopify/TikTok: o link do anuncio traz o "handle"
        // (slug do titulo). Se nao houver id exato, resolve pelo slug do id ou
        // do titulo de cada produto embutido. Nao afeta o link interno da loja.
        function _slugKey(s){ return (s==null?'':String(s)).toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,''); }
        if (urlId && !allProducts[urlId]) {
            var _wanted = _slugKey(urlId);
            for (var _pid in allProducts) {
                if (!allProducts.hasOwnProperty(_pid)) continue;
                var _p = allProducts[_pid];
                var _sid = _slugKey(_pid);
                var _st = _slugKey(_p && (_p.productTitle || _p.title));
                if (_sid === _wanted || _st === _wanted || _sid.substring(0,60) === _wanted || _st.substring(0,60) === _wanted) { urlId = _pid; break; }
            }
        }
        var currentProductId = urlId && allProducts[urlId] ? urlId : "main-product";
        if(urlId && allProducts[urlId] && urlId !== "main-product") { setTimeout(function() { loadProduct(urlId); }, 100); }
        // ViewContent: content_id = SKU_ID exato do catalogo para o produto visualizado.
        (function(){
            try {
                var __vcP = allProducts[currentProductId];
                if (!__vcP) return;
                var __vcTitle = __vcP.productTitle || __vcP.title || '';
                var __vcSku = (typeof window.__catSku==='function') ? window.__catSku(__vcTitle) : __vcTitle;
                var __vcPrice = (typeof window.__ttNum==='function') ? window.__ttNum(__vcP.currentPrice || __vcP.price) : parseFloat(String(__vcP.currentPrice||'0').replace(',','.'))||0;
                var __vcPayload = { content_id:__vcSku, content_type:'product', content_name:__vcTitle, contents:[{ content_id:__vcSku, content_type:'product', content_name:__vcTitle, quantity:1, price:__vcPrice }], quantity:1, price:__vcPrice, value:__vcPrice, currency:'BRL' };
                if (typeof window.__ttTrack === 'function') { window.__ttTrack('ViewContent', __vcPayload); }
                else if (typeof ttq !== 'undefined') { ttq.track('ViewContent', __vcPayload); }
            } catch(e) {}
        })();
        var modalMode = 'buy';
        var useInternalCheckout = true;

        // ===== Favoritos (bookmark) =====
        var favoritedProducts = {};
        var favToastTimer = null;
        function showFavToast(added) {
            var toast = document.getElementById('fav-toast');
            if (!toast) return;
            if (favToastTimer) { clearTimeout(favToastTimer); }
            if (added) {
                toast.className = 'fav-toast toast-added';
                toast.innerHTML = '<div class="fav-toast-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>' +
                    '<div class="fav-toast-msg">Adicionado aos favoritos. Voce pode encontra-lo em Perfil &gt; Favoritos &gt; Produtos.</div>';
            } else {
                toast.className = 'fav-toast toast-removed';
                toast.innerHTML = 'Produto removido dos favoritos';
            }
            requestAnimationFrame(function() { toast.classList.add('show'); });
            favToastTimer = setTimeout(function() { toast.classList.remove('show'); }, added ? 2200 : 1800);
        }
        window.toggleFavorite = function(btn) {
            var isFav = btn.classList.toggle('favorited');
            if (typeof currentProductId !== 'undefined' && currentProductId) {
                favoritedProducts[currentProductId] = isFav;
            }
            showFavToast(isFav);
        };

        // ===== Lightbox de avaliacoes (foto em tela cheia, igual TikTok Shop) =====
        var rlImages = [];
        var rlIndex = 0;
        function rlStarsSVG(count) {
            var s = '';
            for (var i = 0; i < 5; i++) {
                var fill = i < count ? 'currentColor' : 'none';
                s += '<svg viewBox="0 0 24 24" fill="' + fill + '" stroke="currentColor" stroke-width="0" style="' + (i >= count ? 'color:rgba(255,255,255,0.25);' : '') + '"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>';
            }
            return s;
        }
        function rlShow(i) {
            if (i < 0) i = 0;
            if (i > rlImages.length - 1) i = rlImages.length - 1;
            rlIndex = i;
            var img = document.getElementById('rl-image');
            if (img) { img.style.transform = 'translateY(0)'; img.style.opacity = '1'; img.src = rlImages[i]; }
            var cur = document.getElementById('rl-current');
            if (cur) cur.textContent = (i + 1);
        }
        window.openReviewLightbox = function(imgEl) {
            var item = imgEl.closest('.review-item');
            if (!item) return;
            // Coleta todas as fotos da avaliacao clicada
            var imgs = item.querySelectorAll('.rev-img');
            rlImages = [];
            var startIndex = 0;
            for (var k = 0; k < imgs.length; k++) {
                rlImages.push(imgs[k].src);
                if (imgs[k] === imgEl) startIndex = k;
            }
            // Dados da avaliacao
            var nameEl = item.querySelector('.rev-name');
            var variantEl = item.querySelector('.rev-variant');
            var textEl = item.querySelector('.rev-text');
            var avatarEl = item.querySelector('.rev-avatar');
            var starsFilled = item.querySelectorAll('.rev-stars-row .rev-star-icon:not(.empty)').length || 5;
            var name = nameEl ? nameEl.textContent : '';
            document.getElementById('rl-name').textContent = name;
            document.getElementById('rl-variant').textContent = variantEl ? variantEl.textContent : '';
            document.getElementById('rl-text').textContent = textEl ? textEl.textContent : '';
            document.getElementById('rl-stars').innerHTML = rlStarsSVG(starsFilled);
            var rlAvatar = document.getElementById('rl-avatar');
            if (avatarEl) {
                var avImg = avatarEl.querySelector('img');
                rlAvatar.innerHTML = avImg ? '<img src="' + avImg.src + '" alt="">' : (name ? name.charAt(0) : '?');
            } else { rlAvatar.textContent = name ? name.charAt(0) : '?'; }
            document.getElementById('rl-total').textContent = rlImages.length;
            rlShow(startIndex);
            var box = document.getElementById('review-lightbox');
            box.style.display = 'flex';
            requestAnimationFrame(function() { box.classList.add('open'); });
            document.body.style.overflow = 'hidden';
            document.body.classList.add('review-lightbox-open');
        };
        window.closeReviewLightbox = function() {
            var box = document.getElementById('review-lightbox');
            box.classList.remove('open');
            document.body.style.overflow = '';
            document.body.classList.remove('review-lightbox-open');
            setTimeout(function() { box.style.display = 'none'; }, 200);
        };
        // Gestos: arrastar para baixo fecha; arrastar lateral troca a foto
        (function() {
            var stage = document.getElementById('rl-stage');
            if (!stage) return;
            var startX = 0, startY = 0, dx = 0, dy = 0, dragging = false, axis = null;
            function onStart(e) {
                var t = e.touches ? e.touches[0] : e;
                startX = t.clientX; startY = t.clientY; dx = 0; dy = 0; dragging = true; axis = null;
            }
            function onMove(e) {
                if (!dragging) return;
                var t = e.touches ? e.touches[0] : e;
                dx = t.clientX - startX; dy = t.clientY - startY;
                if (!axis && (Math.abs(dx) > 8 || Math.abs(dy) > 8)) axis = Math.abs(dy) > Math.abs(dx) ? 'y' : 'x';
                var img = document.getElementById('rl-image');
                if (axis === 'y' && dy > 0) {
                    if (e.cancelable) e.preventDefault();
                    img.style.transform = 'translateY(' + dy + 'px)';
                    img.style.opacity = String(Math.max(0.3, 1 - dy / 400));
                }
            }
            function onEnd() {
                if (!dragging) return;
                dragging = false;
                var img = document.getElementById('rl-image');
                if (axis === 'y' && dy > 110) { closeReviewLightbox(); return; }
                if (axis === 'x' && Math.abs(dx) > 60) {
                    if (dx < 0) rlShow(rlIndex + 1); else rlShow(rlIndex - 1);
                    return;
                }
                img.style.transform = 'translateY(0)'; img.style.opacity = '1';
            }
            stage.addEventListener('touchstart', onStart, { passive: true });
            stage.addEventListener('touchmove', onMove, { passive: false });
            stage.addEventListener('touchend', onEnd);
            stage.addEventListener('mousedown', onStart);
            window.addEventListener('mousemove', function(e) { if (dragging) onMove(e); });
            window.addEventListener('mouseup', onEnd);
        })();
        document.addEventListener('keydown', function(e) {
            var box = document.getElementById('review-lightbox');
            if (!box || !box.classList.contains('open')) return;
            if (e.key === 'Escape') closeReviewLightbox();
            else if (e.key === 'ArrowRight') rlShow(rlIndex + 1);
            else if (e.key === 'ArrowLeft') rlShow(rlIndex - 1);
        });
        
        // VARIAVEIS DE MOEDA INJETADAS
        var currencySymbol = 'R$';
        var currencyPre = 'R$ ';
        var currencySuf = '';
        var currencyDecimals = 2;
        var currencyLocale = 'pt-BR';
        
        // FUNÇÃO DE FORMATAÇÃO JS LADO CLIENTE
        function formatMoneyJS(val) {
            let num = parseFloat(String(val).replace(/[^0-9.,]/g, '').replace(',', '.'));
            if(isNaN(num)) num = 0;
            return num.toLocaleString(currencyLocale, { minimumFractionDigits: currencyDecimals, maximumFractionDigits: currencyDecimals });
        }

        // Renderiza uma URL de midia da descricao como <video> (se for video) ou <img>
        function descMediaTagJS(url) {
            if (!url) return '';
            if (/\.mp4(\?|$)/i.test(url) || /mime_type=video|video_mp4|\/video\/tos\//i.test(url)) {
                var posterUrl = url.indexOf('#') === -1 ? url + '#t=0.1' : url;
                return '<video src="' + posterUrl + '" controls playsinline muted preload="metadata" referrerpolicy="no-referrer" style="width:100%;height:auto;display:block;background:#000;"></video>';
            }
            return '<img src="' + url + '" alt="Imagem Detalhe do Produto">';
        }

        // Formata a descricao (nome, subtitulos, listas) igual ao produto principal
        function beautifyDescJS(text) {
            if (!text || !text.trim()) return '';
            if (/<(p|div|ul|li|h[1-6]|br)\b/i.test(text)) {
                return '<div class="desc-rich">' + text + '</div>';
            }
            var esc = function(s) { return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'); };
            // Se o texto veio "corrido" (sem quebras de linha, comum nas recomendacoes),
            // reconstroi as quebras antes de bullets e apos pontuacao final.
            var preCheck = text.replace(/\r/g, '');
            if (preCheck.split('\n').filter(function(l){ return l.trim().length > 0; }).length <= 1) {
                preCheck = preCheck
                    .replace(/\s*([•·▪◦●►])\s*/g, '\n$1 ')
                    .replace(/([.!?:])\s+(?=[A-ZÀ-Ý])/g, '$1\n');
                text = preCheck;
            }
            var lines = text.replace(/\r/g, '').split('\n').map(function(l){ return l.trim(); }).filter(function(l){ return l.length > 0; });
            if (lines.length === 0) return '';
            var emojiStart = /^[\u{1F000}-\u{1FAFF}\u{2600}-\u{27BF}\u{2190}-\u{21FF}\u{2B00}-\u{2BFF}\u{FE0F}\u{1F900}-\u{1F9FF}]/u;
            var bulletStart = /^[·•▪◦‣\-\*►]\s*/;
            var html = '';
            var listOpen = false;
            var closeList = function(){ if (listOpen) { html += '</ul>'; listOpen = false; } };
            lines.forEach(function(line, idx) {
                if (idx === 0 && line.length < 90 && !bulletStart.test(line) && !emojiStart.test(line)) {
                    closeList(); html += '<p class="desc-product-name">' + esc(line) + '</p>'; return;
                }
                if (bulletStart.test(line)) {
                    if (!listOpen) { html += '<ul class="desc-list">'; listOpen = true; }
                    var item = line.replace(bulletStart, '').trim();
                    var ci = item.indexOf(':');
                    if (ci > 0 && ci < 45) { html += '<li><strong>' + esc(item.substring(0, ci)) + ':</strong>' + esc(item.substring(ci + 1)) + '</li>'; }
                    else { html += '<li>' + esc(item) + '</li>'; }
                    return;
                }
                closeList();
                var isUpperHeader = line.length < 45 && /[A-ZÀ-Ý]/.test(line) && line === line.toUpperCase();
                var isHeader = emojiStart.test(line) || (line.endsWith(':') && line.length < 60) || isUpperHeader;
                if (isHeader) { html += '<p class="desc-subtitle">' + esc(line) + '</p>'; return; }
                html += '<p class="desc-paragraph">' + esc(line) + '</p>';
            });
            closeList();
            return '<div class="desc-rich">' + html + '</div>';
        }
        
        function updateDeliveryDate() {
            var dateEl = el('#shipping-date');
            if(dateEl) {
                var start = new Date();
                start.setDate(start.getDate() + 3);
                var end = new Date();
                end.setDate(end.getDate() + 6);
                var monthStr = end.toLocaleDateString(currencyLocale, { month: 'short' }).replace('.', '');
                var startDay = start.getDate();
                var endDay = end.getDate();
                var dateString;
                if (start.getMonth() === end.getMonth()) {
                    // Mesmo mes: "8–14 de jun"
                    dateString = startDay + '–' + endDay + ' de ' + monthStr;
                } else {
                    // Meses diferentes: "28 de mai – 3 de jun"
                    var startMonth = start.toLocaleDateString(currencyLocale, { month: 'short' }).replace('.', '');
                    dateString = startDay + ' de ' + startMonth + ' – ' + endDay + ' de ' + monthStr;
                }
                dateEl.textContent = 'Receba até ' + dateString;
            }
        }
        
        function updateVariationsPreview() {
            var p = allProducts[currentProductId];
            var thumbsContainer = el('#variacoes-thumbs');
            var qtdText = el('#variacoes-qtd');
            var row = el('#variacoes-preview-row');
            if(!p || !p.colors || p.colors.length === 0) {
               if(thumbsContainer) thumbsContainer.innerHTML = '';
               if(qtdText) qtdText.textContent = 'Ver mais';
               return;
            }
            if(row) row.style.display = 'flex';
            thumbsContainer.innerHTML = '';
            p.colors.slice(0, 4).forEach(function(c) {
                if(c.imageUrl) {
                    var img = document.createElement('img');
                    img.src = c.imageUrl;
                    img.style.width = '38px'; img.style.height = '38px';
                    img.style.objectFit = 'cover'; img.style.borderRadius = '8px';
                    img.style.background = '#fafafa';
                    thumbsContainer.appendChild(img);
                }
            });
            var totalOpts = (p.colors ? p.colors.length : 0);
            if(totalOpts > 0) qtdText.textContent = totalOpts + ' opções disponíveis';
            else qtdText.textContent = 'Ver opções';
        }

        function startCountdown() { var timeLeft = 4 * 60 + 46; var countdownEl = el('#countdown-timer'); if (!countdownEl) return; setInterval(function() { var m = Math.floor((timeLeft % 3600) / 60).toString().padStart(2,'0'); var s = (timeLeft % 60).toString().padStart(2,'0'); countdownEl.textContent = 'Termina em 00:' + m + ':' + s; if (timeLeft > 0) timeLeft--; else timeLeft = 4*60+46; }, 1000); }
        function setupSliderObserver() { var container = el('.image-slider-wrapper'); var counter = el('#image-counter'); if(!container || !counter) return; container.addEventListener('scroll', function() { var index = Math.round(container.scrollLeft / container.clientWidth) + 1; var total = container.querySelectorAll('img').length; counter.textContent = index + '/' + total; }); }
        function setupScrollObserver() { var tabs = all('.tab-item'); if (tabs.length === 0) return; window.addEventListener('scroll', function() { var scrollPos = window.pageYOffset || document.documentElement.scrollTop; var headerHeight = 100; tabs.forEach(function(tab) { var targetId = tab.getAttribute('href').substring(1); var target = el('#' + targetId); if(target) { var top = target.offsetTop - headerHeight - 20; var bottom = top + target.offsetHeight; if(scrollPos >= top && scrollPos < bottom) { tabs.forEach(t => t.classList.remove('active')); tab.classList.add('active'); } } }); }); }
        
        var mainModal = el('#variation-modal'); var mainBuyBtn = el('#buy-btn'); var selectedColor = null, selectedSize = null;
        
        window.openModal = function(mode) { 
            mainModal.classList.add('active'); 
            modalMode = mode || 'buy'; 
            mainBuyBtn.innerHTML = (modalMode === 'cart') ? 'Adicionar<br>ao carrinho' : 'Comprar com cupom'; 
            selectedColor = null; selectedSize = null; 
            all('.color-option, .size-option').forEach(o => o.classList.remove('selected')); 
            resetModal(); 
            var qEl = el('#quantity-value'); if(qEl) qEl.textContent = '1'; 
            var cOpts = mainModal.querySelectorAll('.color-option'); if(cOpts.length === 1) cOpts[0].click(); else if(cOpts.length === 0) selectedColor = '__none__'; 
            var sOpts = mainModal.querySelectorAll('.size-option'); if(sOpts.length === 1) sOpts[0].click(); else if(sOpts.length === 0) selectedSize = '__none__'; 
            updateBuyButton(); 
        };
        
        window.closeModal = function() { mainModal.classList.remove('active'); };
        if(mainModal) { mainModal.addEventListener('click', function(e) { if(e.target.closest('.color-option')) { all('.color-option').forEach(o => o.classList.remove('selected')); var opt = e.target.closest('.color-option'); opt.classList.add('selected'); selectedColor = opt.dataset.value; var p = allProducts[currentProductId]; var cData = p.colors.find(c => c.name === selectedColor); if(cData && cData.imageUrl) el('.modal-product-image').src = cData.imageUrl; if(cData && cData.price) el('.modal-price').innerHTML = currencySymbol + ' ' + formatMoneyJS(cData.price); updateBuyButton(); } if(e.target.closest('.size-option')) { all('.size-option').forEach(o => o.classList.remove('selected')); e.target.closest('.size-option').classList.add('selected'); selectedSize = e.target.closest('.size-option').dataset.value; updateBuyButton(); } }); }
        window.updateQuantity = function(d) { var qEl = el('#quantity-value'); var v = parseInt(qEl.textContent) + d; if(v >= 1) qEl.textContent = v; };
        function updateBuyButton() { var p = allProducts[currentProductId]; var hasC = p.colors && p.colors.length > 0; var hasS = p.sizes && p.sizes.length > 0; var cOk = !hasC || (selectedColor && selectedColor !== '__none__'); var sOk = !hasS || (selectedSize && selectedSize !== '__none__'); var selectionString = ''; if(selectedColor && selectedColor !== '__none__') selectionString += selectedColor; if(selectedSize && selectedSize !== '__none__') selectionString += (selectionString ? ', ' + selectedSize : ''); if(!selectionString) selectionString = 'Selecione opções'; var txt = el('#modal-selection-text'); if(txt) txt.textContent = selectionString; if(cOk && sOk) { mainBuyBtn.classList.remove('disabled'); mainBuyBtn.classList.add('enabled'); } else { mainBuyBtn.classList.add('disabled'); mainBuyBtn.classList.remove('enabled'); } }
        window.handleMainBuyClick = function(e) { 
            if(mainBuyBtn.classList.contains('disabled')) { 
                alert('Selecione opções'); 
                return; 
            } 
            
            var p = allProducts[currentProductId]; 
            var qty = parseInt(el('#quantity-value').textContent); 
            var variantImg = p.mainImage; 
            var variantPrice = p.currentPrice; 
            var variantUrl = p.productUrl; 

            // Se houver variação selecionada, atualiza imagem, preço e link de checkout da variação
            if(p.colors && p.colors.length > 0) { 
                var cData = p.colors.find(c => c.name === selectedColor) || p.colors[0]; 
                variantImg = cData.imageUrl; 
                variantPrice = cData.price; 
                if(cData.checkoutUrl && cData.checkoutUrl.trim() !== "") variantUrl = cData.checkoutUrl; 
            } 

            // --- LÓGICA DE DECISÃO ---
            // Se o modo for 'cart' E o usuário marcou para usar checkout PRÓPRIO (useInternalCheckout = true)
            if(modalMode === 'cart' && useInternalCheckout) { 
                // COMPORTAMENTO NORMAL: Adiciona ao carrinho
                const newItem = { 
                    id: currentProductId + '-' + Date.now(), 
                    title: p.productTitle, 
                    price: variantPrice, 
                    image: variantImg, 
                    color: selectedColor === '__none__' ? '' : selectedColor, 
                    size: selectedSize === '__none__' ? '' : selectedSize, 
                    qty: qty, 
                    selected: true 
                }; 
                let stored = localStorage.getItem('tktk_cart_site-mx3v348jyloixg'); 
                let items = stored ? JSON.parse(stored) : []; 
                items.push(newItem); 
                localStorage.setItem('tktk_cart_site-mx3v348jyloixg', JSON.stringify(items)); 
                updateCartCount(); 
                closeModal(); 
                showToast(); 
                // AddToCart: content_id = SKU_ID exato do catalogo para o item adicionado.
                try {
                    var __atcSku = (typeof window.__catSku==='function') ? window.__catSku(newItem.title) : newItem.title;
                    var __atcPrice = (typeof window.__ttNum==='function') ? window.__ttNum(newItem.price) : parseFloat(String(newItem.price).replace(',','.'))||0;
                    var __atcQty = parseInt(newItem.qty,10)||1;
                    var __atcPayload = { content_id:__atcSku, content_type:'product', content_name:newItem.title, contents:[{ content_id:__atcSku, content_type:'product', content_name:newItem.title, quantity:__atcQty, price:__atcPrice }], quantity:__atcQty, price:__atcPrice, value:__atcPrice*__atcQty, currency:'BRL' };
                    if (typeof window.__ttTrack === 'function') { window.__ttTrack('AddToCart', __atcPayload); }
                    else if (typeof ttq !== 'undefined') { ttq.track('AddToCart', __atcPayload); }
                } catch(e) {}
            } else { 
                // COMPORTAMENTO DIRETO: 
                // Se for o botão 'Comprar Agora' OU se o Checkout Externo estiver ativo (useInternalCheckout = false)
                if(useInternalCheckout) { 
                    // AddToCart no fluxo "Comprar Agora" (mantem o funil completo antes do checkout).
                    try {
                        var __bnSku = (typeof window.__catSku==='function') ? window.__catSku(p.productTitle) : p.productTitle;
                        var __bnPrice = (typeof window.__ttNum==='function') ? window.__ttNum(variantPrice) : parseFloat(String(variantPrice).replace(',','.'))||0;
                        var __bnQty = parseInt(qty,10)||1;
                        var __bnPayload = { content_id:__bnSku, content_type:'product', content_name:p.productTitle, contents:[{ content_id:__bnSku, content_type:'product', content_name:p.productTitle, quantity:__bnQty, price:__bnPrice }], quantity:__bnQty, price:__bnPrice, value:__bnPrice*__bnQty, currency:'BRL' };
                        if (typeof window.__ttTrack === 'function') { window.__ttTrack('AddToCart', __bnPayload); }
                        else if (typeof ttq !== 'undefined') { ttq.track('AddToCart', __bnPayload); }
                    } catch(e) {}
                    // Vai para o seu checkout.php
                    goToCheckout([{ 
                        title: p.productTitle, 
                        price: variantPrice, 
                        image: variantImg, 
                        color: selectedColor === '__none__' ? '' : selectedColor, 
                        size: selectedSize === '__none__' ? '' : selectedSize, 
                        qty: qty 
                    }]); 
                } else { 
                    // Vai direto para o LINK EXTERNO configurado na variação/produto
                    window.location.href = variantUrl; 
                } 
            } 
        };
        function showToast() { var t = el('#added-toast'); t.style.display = 'flex'; setTimeout(function() { t.style.display = 'none'; }, 2000); }
        window.resgatarOferta = function(btn, title) {
            try { var __e = window.event; if (__e && __e.stopPropagation) __e.stopPropagation(); } catch(e) {}
            if (btn.disabled) return;
            btn.textContent = 'Aplicado';
            btn.disabled = true;
            btn.style.background = '#fff';
            btn.style.color = '#fe2c55';
            btn.style.border = '1px solid #fe2c55';
            var x = document.getElementById('cupom-toast-mini');
            if (!x) { x = document.createElement('div'); x.id = 'cupom-toast-mini'; x.className = 'coupon-toast-mini'; document.body.appendChild(x); }
            x.textContent = 'Cupom reivindicado';
            x.classList.add('show');
            setTimeout(function() { x.classList.remove('show'); }, 2500);
        };
        function updateCartCount() { 
            let stored = localStorage.getItem('tktk_cart_site-mx3v348jyloixg'); 
            let items = stored ? JSON.parse(stored) : []; 
            var badge = el('.cart-badge'); 
            var total = items.reduce((acc, item) => acc + item.qty, 0); 
            if(badge) { 
                if(total > 0) { 
                    badge.textContent = total; 
                    badge.style.display = 'flex'; 
                } else { 
                    badge.textContent = '0'; 
                    badge.style.display = 'none'; 
                } 
            } 
        }

        function goToCheckout(items) { 
            var total = items.reduce((acc, i) => acc + (parseFloat(String(i.price).replace(',', '.')) * i.qty), 0); 
            var payload = {
                produto: items.length > 1 ? 'Pedido (' + items.length + ' itens)' : items[0].title,
                preco: total.toFixed(2).replace('.', ','),
                quantidade: 1,
                items: items.map(function(i) {
                    return {
                        title: i.title,
                        price: i.price,
                        image: i.image,
                        qty: i.qty,
                        variant: (i.color ? i.color : '') + (i.size ? ' ' + i.size : '')
                    };
                })
            };
            try { sessionStorage.setItem('tktk_cart_site-mx3v348jyloixg'.replace('tktk_cart', 'tktk_checkout'), JSON.stringify(payload)); } catch (e) {}
            window.location.href = 'checkout.php';
        }

        function resetModal() { 
            var product = allProducts[currentProductId]; 
            if (!product) return; 
            const originalPriceNum = parseFloat(String(product.originalPrice || product.currentPrice || '0').replace(',', '.')) || 0; 
            const currentPriceNum = parseFloat(String(product.currentPrice || '0').replace(',', '.')) || 0; 
            const displayOriginalPrice = originalPriceNum.toLocaleString(currencyLocale, { minimumFractionDigits: currencyDecimals, maximumFractionDigits: currencyDecimals }); 
            const displayCurrentPrice = currentPriceNum.toLocaleString(currencyLocale, { minimumFractionDigits: currencyDecimals, maximumFractionDigits: currencyDecimals });
            
            let discountBadgeHTML = ''; if (originalPriceNum > currentPriceNum) { var percent = Math.round(((originalPriceNum - currentPriceNum) / originalPriceNum) * 100); if (percent > 0) discountBadgeHTML = '<span class="modal-discount-badge">-' + percent + '%</span>'; } 
            
            let priceHTML = '<div class="price-row-modal">' + discountBadgeHTML + '<span class="modal-price">' + currencyPre + displayCurrentPrice + currencySuf + '</span></div>'; if (originalPriceNum > currentPriceNum) { priceHTML += '<div class="modal-old-price">' + currencyPre + displayOriginalPrice + currencySuf + '</div>'; } 
            
            var headerInfo = mainModal.querySelector('.modal-header-info'); if(headerInfo) headerInfo.innerHTML = priceHTML + '<div class="modal-selection-text" id="modal-selection-text">Selecione opções</div>'; var headerImg = mainModal.querySelector('.modal-product-image'); if(headerImg) headerImg.src = product.mainImage || 'https://placehold.co/96x96?text=?'; var html = ''; if (product.colors && product.colors.length > 0) { var colorsHTML = product.colors.map(function(c) { var imgHtml = c.imageUrl ? '<img src="' + c.imageUrl + '" alt="' + c.name + '">' : '<img src="https://placehold.co/80x80?text=." alt="' + c.name + '">'; return '<div class="color-option" data-value="' + c.name + '">' + imgHtml + '<span>' + c.name + '</span>' + '</div>'; }).join(''); var title = product.variation1Title || 'Cor'; html += '<div class="option-group"><div class="option-title">' + title + '</div><div class="color-options">' + colorsHTML + '</div></div>'; } if (product.sizes && product.sizes.length > 0) { var sizesHTML = product.sizes.map(function(s) { return '<div class="size-option" data-value="' + s + '">' + s + '</div>'; }).join(''); var title = product.variation2Title || 'Tamanho'; html += '<div class="option-group"><div class="option-title">' + title + '</div><div class="size-options">' + sizesHTML + '</div></div>'; } html += '<div class="quantity-section"><div class="option-title">Quantidade</div><div class="quantity-selector"><button class="quantity-btn" onclick="updateQuantity(-1)">-</button><div class="quantity-value" id="quantity-value">1</div><button class="quantity-btn" onclick="updateQuantity(1)">+</button></div></div>'; var body = mainModal.querySelector('.modal-body'); if(body) body.innerHTML = html; selectedColor = null; selectedSize = null; updateBuyButton(); 
        }
        
        window.loadProduct = function(productId) { 
            if (!allProducts[productId]) { console.error('Produto não encontrado:', productId); return; } currentProductId = productId; var product = allProducts[currentProductId]; try { var __lpTitle = product.productTitle || product.title || ''; var __lpSku = (typeof window.__catSku==='function') ? window.__catSku(__lpTitle) : __lpTitle; var __lpPrice = (typeof window.__ttNum==='function') ? window.__ttNum(product.currentPrice || product.price) : parseFloat(String(product.currentPrice||'0').replace(',','.'))||0; var __lpPayload = { content_id:__lpSku, content_type:'product', content_name:__lpTitle, contents:[{ content_id:__lpSku, content_type:'product', content_name:__lpTitle, quantity:1, price:__lpPrice }], quantity:1, price:__lpPrice, value:__lpPrice, currency:'BRL' }; if (typeof window.__ttTrack === 'function') { window.__ttTrack('ViewContent', __lpPayload); } else if (typeof ttq !== 'undefined') { ttq.track('ViewContent', __lpPayload); } } catch(e) {} var allImages = [product.mainImage].concat(product.additionalImages || []).filter(Boolean); var allImagesHTML = allImages.map(function(img) { return '<img class="product-image" src="' + (img || 'https://placehold.co/500x500?text=?') + '" alt="' + (product.productTitle || 'Imagem do produto') + '">'; }).join(''); const sliderWrapper = el('.image-slider-wrapper'); if (sliderWrapper) sliderWrapper.innerHTML = allImagesHTML; 
            
            var currentPriceNum = parseFloat(String(product.currentPrice || '0').replace(',', '.')) || 0; var discountPercentage = parseInt(product.recommendationDiscount) || 40; var discountDecimal = discountPercentage / 100; var calculatedOriginalPriceNum = (discountDecimal > 0 && discountDecimal < 1) ? (currentPriceNum / (1 - discountDecimal)) : currentPriceNum; 
            
            var displayOriginalPrice = calculatedOriginalPriceNum.toLocaleString(currencyLocale, { minimumFractionDigits: currencyDecimals, maximumFractionDigits: currencyDecimals }); 
            var displayCurrentPrice = currentPriceNum.toLocaleString(currencyLocale, { minimumFractionDigits: currencyDecimals, maximumFractionDigits: currencyDecimals }); 
            
            var flashDealHTML = '<section class="clean-price-section" style="margin: -16px -16px 0px -16px; padding: 12px 16px 11px 16px; background: linear-gradient(90deg, #fe2c55 0%, #ee6836 100%); min-height: 36px; box-shadow: 0 2px 12px #0001; display: flex; flex-direction: column; justify-content: center;">' +
            '<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 0;">' +
                '<div style="display: flex; align-items: center; gap: 8px;">' +
                    '<div style="display: flex; flex-direction: column; align-items: flex-start; gap: 0;">' +
                        '<div style="display: flex; flex-direction: row; align-items: center; gap: 6px;">' +
                            '<span id="discount-percent" style="background: rgba(0, 0, 0, 0.18); color: #ffffff; padding: 3px 6px; border-radius: 4px; font-size: 12px; font-weight: 800; display: inline-block;">-' + discountPercentage + '%</span>' +
                            '<span id="price-current" style="font-family: \'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size: 27px; font-weight: 800; color: #ffffff; line-height: 1;">' + currencyPre + displayCurrentPrice + currencySuf + '</span>' +
                            '<img src="img/bilhete.png" alt="Bilhete" style="margin-left: 2px; width: 18px; height: 18px; display: inline-block; filter: brightness(0) invert(1);">' +
                        '</div>' +
                        '<span id="price-compare" style="text-decoration: line-through; color: rgba(255, 255, 255, 0.8); font-size: 11px; display: inline-block; margin-left: 0px; margin-top: 3px;">' + currencyPre + displayOriginalPrice + currencySuf + '</span>' +
                    '</div>' +
                '</div>' +
                '<div style="display: flex; flex-direction: column; align-items: flex-end;">' +
                    '<div style="display: flex; align-items: center; background: #fff8f800; padding: 0;">' +
                        '<img src="img/raio.png" alt="Oferta Relâmpago" style="width: 11px; height: 11px; display: inline-block; vertical-align: middle; margin-right: 4px; filter: brightness(0) invert(1);">' +
                        '<span style="color: #ffffff; font-size: 11px; font-weight: 700;">Oferta Relámpago</span>' +
                    '</div>' +
                    '<div style="margin-top: 3px; display: flex; align-items: center;">' +
                        '<span id="countdown-timer" style="color: #ffffff; font-size: 12px; font-weight: 600;">Termina em 00:04:46</span>' +
                    '</div>' +
                '</div>' +
            '</div>' +
        '</section>';
            
            var priceSectionElement = el('.clean-price-section'); if (priceSectionElement) priceSectionElement.outerHTML = flashDealHTML; 
            var instValEl = el('.installments-value'); if (instValEl) { var instNum = parseFloat(String(product.currentPrice || '0').replace(/[^0-9.,]/g, '').replace(',', '.')) || 0; instValEl.textContent = currencyPre + (instNum > 0 ? formatMoneyJS(instNum / 12) : '') + currencySuf; }
            
            var couponTicketSvg = '<svg class="coupon-ticket-icon" viewBox="0 0 507 346"><g transform="translate(0,346) scale(0.1,-0.1)" fill="currentColor" stroke="none"><path d="M520 3287 c-146 -50 -246 -137 -309 -269 -21 -46 -44 -107 -50 -136 -7 -31 -11 -177 -11 -358 0 -252 3 -311 15 -341 36 -87 76 -106 230 -113 92 -5 131 -11 167 -27 66 -30 143 -105 175 -172 25 -49 28 -67 28 -151 0 -84 -3 -102 -28 -152 -33 -68 -90 -121 -165 -156 -44 -20 -76 -26 -151 -29 -137 -6 -157 -10 -198 -46 -70 -62 -73 -74 -73 -422 0 -345 6 -392 63 -499 41 -79 125 -163 207 -208 128 -71 66 -68 1281 -68 1089 0 1093 0 1136 21 30 15 52 35 71 67 26 45 27 54 32 220 l5 174 37 34 c40 36 50 38 185 37 68 0 101 -16 130 -60 15 -22 19 -57 23 -203 5 -176 5 -177 34 -214 58 -77 48 -76 611 -76 542 0 550 1 661 56 136 69 243 211 273 362 6 30 11 186 11 363 0 256 -3 316 -15 346 -36 87 -82 109 -235 115 -99 4 -123 8 -172 32 -118 56 -189 163 -196 293 -7 117 36 209 135 289 67 54 134 74 255 74 119 0 169 22 205 90 23 42 23 48 23 364 0 354 -4 386 -62 506 -40 83 -141 184 -223 224 -116 57 -108 56 -657 56 -553 0 -547 1 -600 -56 -42 -45 -48 -75 -49 -237 0 -174 -9 -211 -58 -244 -29 -20 -47 -23 -127 -23 -101 0 -149 15 -175 54 -10 15 -15 70 -19 201 -6 201 -12 223 -77 272 l-36 28 -1121 2 -1121 3 -65 -23z m2733 -917 c53 -25 67 -73 67 -220 0 -209 -25 -240 -190 -240 -77 0 -101 4 -127 20 -55 33 -63 62 -63 221 0 132 2 145 23 176 33 49 77 64 177 60 47 -2 98 -10 113 -17z m-8 -841 c61 -30 70 -56 73 -212 2 -121 0 -147 -15 -176 -32 -62 -62 -76 -166 -76 -108 0 -148 14 -177 60 -18 28 -20 49 -20 176 0 94 5 152 13 168 16 32 57 61 98 70 51 12 162 5 194 -10z"/></g></svg>'; var extraDiscountsHTML = (product.extraDiscounts || []).map(function(d, i) { return '<span class="extra-discount-badge">' + (i === 0 ? couponTicketSvg : '') + d + '</span>'; }).join(''); const extraDiscContainer = el('.extra-discounts-container'); if (extraDiscContainer) extraDiscContainer.innerHTML = extraDiscountsHTML; const couponRowEl = el('#coupon-discount-row'); if (couponRowEl) couponRowEl.style.display = (product.extraDiscounts && product.extraDiscounts.length) ? 'flex' : 'none'; var productBadgeHTML = product.productBadge ? '<span class="product-title-badge">' + product.productBadge + '</span> ' : ''; const titleEl = el('.product-title'); if (titleEl) titleEl.innerHTML = productBadgeHTML + (product.productTitle || ''); var favBtnEl = el('#fav-btn'); if (favBtnEl) { if (favoritedProducts[currentProductId]) favBtnEl.classList.add('favorited'); else favBtnEl.classList.remove('favorited'); } var ratingSalesHTML = ''; if (product.productRating && product.reviewCount) ratingSalesHTML += '<svg class="star-icon" viewBox="0 0 24 24" fill="#fbbf24" stroke="none" style="width:16px;height:16px;vertical-align:middle;margin-right:2px;"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg> <span style="font-weight:600;color:#000;">' + product.productRating + '</span> <span style="color:#0066cc;">(' + product.reviewCount + ')</span>'; if (product.salesCount) ratingSalesHTML += ' <span style="color:#666;">| ' + product.salesCount + ' vendido(s)</span>'; const ratingSalesEl = el('.rating-sales-container span'); if (ratingSalesEl) ratingSalesEl.innerHTML = ratingSalesHTML.trim(); var sellerAvatarHTML = product.storeLogoUrl ? '<img src="' + product.storeLogoUrl + '" alt="Logo ' + product.storeName + '">' : (product.storeName || '?').charAt(0); const sellerAvatarEl = el('.seller-avatar'); if (sellerAvatarEl) sellerAvatarEl.innerHTML = sellerAvatarHTML; const sellerNameEl = el('.seller-name'); if (sellerNameEl) sellerNameEl.textContent = product.storeName || ''; const sellerSalesEl = el('.seller-sales'); if (sellerSalesEl) sellerSalesEl.textContent = (product.storeSales || '0') + ' vendido(s)'; var descriptionBlocksHTML = Array.isArray(product.descriptionBlocks) && product.descriptionBlocks.length ? product.descriptionBlocks.map(function(block) { if (!block || typeof block !== 'object') return ''; if ((block.type === 'video' || block.type === 'image') && block.url) return descMediaTagJS(block.url); if (block.type === 'text' && block.text) return beautifyDescJS(block.text); return ''; }).join('') : ((product.descriptionImages || []).map(function(url) { return descMediaTagJS(url); }).join('') + ((product.productDescription || '') ? beautifyDescJS(product.productDescription || '') : '')); const descContentEl = el('#description .description-content'); if (descContentEl) descContentEl.innerHTML = '<h3 class="section-title">Descrição</h3>' + descriptionBlocksHTML; var reviewsHTML = (product.reviews || []).map(function(r) { var avatarContent = r.avatarUrl ? '<img src="' + r.avatarUrl + '" class="rev-avatar">' : '<div class="rev-avatar" style="background:#ddd;display:flex;align-items:center;justify-content:center;font-size:10px;">' + (r.name || "A").charAt(0) + '</div>'; var stars = ''; for(let i=0; i<5; i++) { const fill = i < (r.stars||5) ? 'currentColor' : 'none'; const cls = i < (r.stars||5) ? 'rev-star-icon' : 'rev-star-icon empty'; stars += '<svg class="' + cls + '" viewBox="0 0 24 24" fill="' + fill + '" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>'; } var variantText = r.details ? r.details : "Item: Padrão"; return '<div class="review-item"><div class="rev-user-row">' + avatarContent + '<div class="rev-name">' + r.name + '</div></div><div class="rev-stars-row">' + stars + '</div><div class="rev-variant">' + variantText + '</div><div class="rev-text">' + r.text + '</div>' + (r.images && r.images.length > 0 ? '<div class="rev-imgs" style="display:flex;gap:6px;flex-wrap:wrap;margin-top:8px;">' + r.images.slice(0,5).map(function(img) { return '<img class="rev-img" src="' + img + '" alt="Foto" style="width:60px;height:60px;object-fit:cover;border-radius:6px;cursor:pointer;" onclick="openReviewLightbox(this)">'; }).join('') + '</div>' : (r.image ? '<img class="rev-img" src="' + r.image + '" alt="Foto" style="cursor:pointer;" onclick="openReviewLightbox(this)">' : '')) + '</div>'; }).join(''); var pScore = product.productRating || "4.9"; var headerScoreHTML = '<div class="reviews-header-top"><div class="reviews-title">Avaliações (' + (product.reviewCount || (product.reviews||[]).length) + ')</div><a href="#" class="reviews-more">Ver mais ></a></div><div class="reviews-score-container"><span class="reviews-score-val">' + pScore + '</span><span class="reviews-score-max">/5</span><div class="reviews-score-stars">'; for(let i=0; i<5; i++) { const fill = i < Math.round(parseFloat(pScore)) ? 'currentColor' : 'none'; const cls = i < Math.round(parseFloat(pScore)) ? '' : 'empty'; headerScoreHTML += '<svg style="width:16px;height:16px;color:#fbbf24" class="' + cls + '" viewBox="0 0 24 24" fill="' + fill + '" stroke="currentColor" stroke-width="0"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>'; } headerScoreHTML += '</div></div>'; const reviewSectionEl = el('#reviews .reviews-section'); if (reviewSectionEl) reviewSectionEl.innerHTML = headerScoreHTML + reviewsHTML; var recommendationIds = product.recommendationIds || []; var recommendationsHTML = recommendationIds.map(function(recId) { var rec = allProducts[recId]; if (!rec) return ''; var title = rec.productTitle || rec.title || 'Produto'; var image = rec.mainImage || rec.image || 'https://placehold.co/200x200?text=?'; var price = formatMoneyJS(rec.currentPrice || rec.price); return '<div class="recommendation-item" onclick="loadProduct(' + "'" + recId + "'" + ')"><img class="recommendation-image" src="' + image + '" alt="' + title + '"><div class="recommendation-info"><div class="recommendation-title">' + title + '</div><div class="recommendation-price-row"><span class="recommendation-price">' + currencySymbol + ' ' + price + '</span></div></div></div>'; }).join(''); const recGridEl = el('#recommendations .recommendations-grid'); if (recGridEl) recGridEl.innerHTML = recommendationsHTML; var pageFooterHTML = '<div class="page-footer-grid"><div class="page-footer-col"><h4>Institucional</h4><ul><li><a href="' + (product.footerLinkPrivacy || '#') + '">Política de Privacidade</a></li><li><a href="' + (product.footerLinkExchanges || '#') + '">Trocas e Devoluções</a></li><li><a href="' + (product.footerLinkShipping || '#') + '">Política de Envio</a></li><li><a href="' + (product.footerLinkTerms || '#') + '">Termos de Uso</a></li></ul></div><div class="page-footer-col"><h4>Atendimento</h4><p>Email: ' + (product.footerEmail || '') + '</p><p>WhatsApp: ' + (product.footerWhatsapp || '') + '</p><p>Endereço: ' + (product.footerAddress || '') + '</p></div><div class="page-footer-col"><h4>Sobre nós</h4><p>CNPJ: ' + (product.footerCnpj || '') + '</p><p>Razão Social: ' + (product.footerCompanyName || '') + '</p><p>' + (product.footerSecurityText || '') + '</p>' + (product.footerSecuritySealsImg ? '<img src="' + product.footerSecuritySealsImg + '" alt="Selos de Segurança">' : '') + '</div></div><div class="page-footer-copyright"><p>&copy; ' + (product.footerCopyrightYear || '') + ' - ' + (product.footerCopyrightText || '') + '. Todos os direitos reservados.</p></div>'; const footerContainerEl = el('.page-footer-container'); if (footerContainerEl) footerContainerEl.innerHTML = pageFooterHTML; const visitBtn = el('.visit-btn'); if (visitBtn) visitBtn.setAttribute('onclick', "window.location.href='loja.html'"); 
            
            updateDeliveryDate();
            updateVariationsPreview();
            
            // Atualizar secao de recomendacoes com o layout completo (estrelas, frete gratis, preco riscado)
            var recsGrid = el('.recommendations-grid');
            if (recsGrid) {
                var recsHTML = '';
                Object.keys(allProducts).forEach(function(pid) {
                    if (pid !== currentProductId) {
                        var rec = allProducts[pid];
                        var recTitle = rec.productTitle || rec.title || 'Produto';
                        var recImage = rec.mainImage || rec.image || 'https://placehold.co/200x200';
                        var recPriceNum = parseFloat(String(rec.currentPrice || rec.price || '0').replace(/[^0-9.,]/g, '').replace(',', '.')) || 0;
                        var recOriginalPriceNum = parseFloat(String(rec.originalPrice || rec.currentPrice || '0').replace(/[^0-9.,]/g, '').replace(',', '.')) || 0;
                        var recPrice = recPriceNum.toLocaleString(currencyLocale, { minimumFractionDigits: currencyDecimals, maximumFractionDigits: currencyDecimals });
                        var recOriginalPrice = recOriginalPriceNum.toLocaleString(currencyLocale, { minimumFractionDigits: currencyDecimals, maximumFractionDigits: currencyDecimals });
                        var recRating = rec.productRating || '4.9';
                        var recSales = rec.salesCount || '100';
                        var hasDiscount = recOriginalPriceNum > recPriceNum;
                        var pidSafe = pid.replace(/'/g, "\'");
                        
                        recsHTML += '<div class="recommendation-item" onclick="loadProduct(\'' + pidSafe + '\')">' +
                            '<img class="recommendation-image" src="' + recImage + '" alt="' + recTitle + '">' +
                            '<div class="recommendation-info">' +
                                '<div class="recommendation-title">' + recTitle + '</div>' +
                                '<div class="recommendation-price-row">' +
                                    '<span class="recommendation-price">' + currencyPre + recPrice + currencySuf + '</span>' +
                                    (hasDiscount ? '<span class="recommendation-original-price">' + currencyPre + recOriginalPrice + currencySuf + '</span>' : '') +
                                '</div>' +
                                '<div class="recommendation-badges">' +
                                    '<span class="rec-badge-shipping">Frete grátis</span>' +
                                    '<span class="rec-badge-installment">3x sem juros</span>' +
                                '</div>' +
                                '<div class="recommendation-rating">' +
                                    '<svg class="rec-star-icon" viewBox="0 0 24 24" fill="#fbbf24" stroke="none"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>' +
                                    '<span style="font-weight:600;color:#000;margin-left:2px;">' + recRating + '</span>' +
                                    '<span style="color:#0066cc;margin-left:2px;">(' + (rec.reviewCount || '0') + ')</span>' +
                                    '<span style="color:#666;margin-left:4px;">| ' + recSales + ' vendido(s)</span>' +
                                '</div>' +
                            '</div>' +
                        '</div>';
                    }
                });
                recsGrid.innerHTML = recsHTML;
            }
            
            resetModal(); setupSliderObserver(); setupScrollObserver(); startCountdown(); window.scrollTo(0, 0); document.body.scrollTop = 0; document.documentElement.scrollTop = 0; setTimeout(function(){ window.scrollTo(0, 0); }, 100); 
        };
        
        var tabs = all('.tab-item'); if (tabs.length > 0) { tabs.forEach(function(tab) { tab.addEventListener('click', function(e) { e.preventDefault(); tabs.forEach(t => t.classList.remove('active')); tab.classList.add('active'); var targetId = tab.getAttribute('href').substring(1); var targetElement = el('#' + targetId); if(targetElement) { const headerHeight = 90; const elementPosition = targetElement.getBoundingClientRect().top + window.pageYOffset; const offsetPosition = elementPosition - headerHeight; window.scrollTo({ top: offsetPosition, behavior: "smooth" }); } }); }); }
        startCountdown(); var cartContainer = el('.cart-container'); if(cartContainer) { cartContainer.style.cursor = 'pointer'; cartContainer.onclick = function() { window.location.href = 'carrinho.html'; }; }
        
        updateCartCount(); setupSliderObserver(); setupScrollObserver(); resetModal(); updateDeliveryDate(); updateVariationsPreview();
    });
    </script>
<script>
        (function() {
            var params = window.location.search;
            if (params) {
                document.querySelectorAll('a').forEach(function(link) {
                    var currentUrl = link.getAttribute('href');
                    if (currentUrl && currentUrl.indexOf('#') !== 0 && currentUrl.indexOf('javascript') === -1) {
                        var separator = currentUrl.indexOf('?') === -1 ? '?' : '&';
                        link.setAttribute('href', currentUrl + separator + params.substring(1));
                    }
                });
            }
        })();
        </script>

</body>
</html>