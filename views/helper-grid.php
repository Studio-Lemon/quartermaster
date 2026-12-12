<button class="grid-trigger">
   Toggle grid
</button>
<div class="grid-overlay">
   <div class="container">
      <div class="row">
         <div class="col-1">
            <span></span>
         </div>
         <div class="col-1">
            <span></span>
         </div>
         <div class="col-1">
            <span></span>
         </div>
         <div class="col-1">
            <span></span>
         </div>
         <div class="col-1">
            <span></span>
         </div>
         <div class="col-1">
            <span></span>
         </div>
         <div class="col-1">
            <span></span>
         </div>
         <div class="col-1">
            <span></span>
         </div>
         <div class="col-1">
            <span></span>
         </div>
         <div class="col-1">
            <span></span>
         </div>
         <div class="col-1">
            <span></span>
         </div>
         <div class="col-1">
            <span></span>
         </div>
      </div>
   </div>
</div>
<style>
   .grid-trigger {
      position: fixed;
      bottom: 0;
      display: block;
      background: #333 !important;
      border-top-left-radius: 5px !important;
      border-top-right-radius: 5px !important;
      color: #f2f2f2 !important;
      font-weight: bold;
      border: 0;
      padding: 10px 15px;
      right: 10px;
      font-size: 14px;
      box-shadow: 2px 2px 2px #00000040;
      z-index: 10000;
      cursor: pointer;
   }

   .grid-overlay {
      position: fixed;
      top: 0;
      right: 0;
      bottom: 0;
      left: 0;
      z-index: 10000;
      pointer-events: none;
      opacity: 0.1;
      display: none;
   }

   .grid-overlay.active {
      display: block;
   }

   .grid-overlay span {
      display: block;
      height: 100vh;
      background: red;
   }
</style>