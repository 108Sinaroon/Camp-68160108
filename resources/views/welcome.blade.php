<html lang="en" dir="ltr" data-color-theme="Blue_Theme" class="light selected" data-layout="vertical" data-boxed-layout="boxed" data-card="shadow"><head>
	<!-- Required meta tags -->
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Favicon icon-->
<link rel="shortcut icon" type="image/png" href="./assets/images/logos/favicon.png">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.44.0/tabler-icons.min.css">
<!-- Core Css -->
<link rel="stylesheet" href="./assets/css/theme.css">
	<title>TailwindAdmin TailwindCSS HTML Admin Template</title>
	<link rel="stylesheet" href="./assets/libs/owl.carousel/dist/assets/owl.carousel.min.css">
<style id="apexcharts-css">@keyframes opaque {
  0% {
    opacity: 0
  }

  to {
    opacity: 1
  }
}

@keyframes resizeanim {

  0%,
  to {
    opacity: 0
  }
}

.apexcharts-canvas {
  position: relative;
  direction: ltr !important;
  user-select: none
}

.apexcharts-canvas ::-webkit-scrollbar {
  -webkit-appearance: none;
  width: 6px
}

.apexcharts-canvas ::-webkit-scrollbar-thumb {
  border-radius: 4px;
  background-color: rgba(0, 0, 0, .5);
  box-shadow: 0 0 1px rgba(255, 255, 255, .5);
  -webkit-box-shadow: 0 0 1px rgba(255, 255, 255, .5)
}

.apexcharts-inner {
  position: relative
}

.apexcharts-text tspan {
  font-family: inherit
}

rect.legend-mouseover-inactive,
.legend-mouseover-inactive rect,
.legend-mouseover-inactive path,
.legend-mouseover-inactive circle,
.legend-mouseover-inactive line,
.legend-mouseover-inactive text.apexcharts-yaxis-title-text,
.legend-mouseover-inactive text.apexcharts-yaxis-label {
  transition: .15s ease all;
  opacity: .2
}

.apexcharts-legend-text {
  padding-left: 15px;
  margin-left: -15px;
}

.apexcharts-series-collapsed {
  opacity: 0
}

.apexcharts-tooltip {
  border-radius: 5px;
  box-shadow: 2px 2px 6px -4px #999;
  cursor: default;
  font-size: 14px;
  left: 62px;
  opacity: 0;
  pointer-events: none;
  position: absolute;
  top: 20px;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  white-space: nowrap;
  z-index: 12;
  transition: .15s ease all
}

.apexcharts-tooltip.apexcharts-active {
  opacity: 1;
  transition: .15s ease all
}

.apexcharts-tooltip.apexcharts-theme-light {
  border: 1px solid #e3e3e3;
  background: rgba(255, 255, 255, .96)
}

.apexcharts-tooltip.apexcharts-theme-dark {
  color: #fff;
  background: rgba(30, 30, 30, .8)
}

.apexcharts-tooltip * {
  font-family: inherit
}

.apexcharts-tooltip-title {
  padding: 6px;
  font-size: 15px;
  margin-bottom: 4px
}

.apexcharts-tooltip.apexcharts-theme-light .apexcharts-tooltip-title {
  background: #eceff1;
  border-bottom: 1px solid #ddd
}

.apexcharts-tooltip.apexcharts-theme-dark .apexcharts-tooltip-title {
  background: rgba(0, 0, 0, .7);
  border-bottom: 1px solid #333
}

.apexcharts-tooltip-text-goals-value,
.apexcharts-tooltip-text-y-value,
.apexcharts-tooltip-text-z-value {
  display: inline-block;
  margin-left: 5px;
  font-weight: 600
}

.apexcharts-tooltip-text-goals-label:empty,
.apexcharts-tooltip-text-goals-value:empty,
.apexcharts-tooltip-text-y-label:empty,
.apexcharts-tooltip-text-y-value:empty,
.apexcharts-tooltip-text-z-value:empty,
.apexcharts-tooltip-title:empty {
  display: none
}

.apexcharts-tooltip-text-goals-label,
.apexcharts-tooltip-text-goals-value {
  padding: 6px 0 5px
}

.apexcharts-tooltip-goals-group,
.apexcharts-tooltip-text-goals-label,
.apexcharts-tooltip-text-goals-value {
  display: flex
}

.apexcharts-tooltip-text-goals-label:not(:empty),
.apexcharts-tooltip-text-goals-value:not(:empty) {
  margin-top: -6px
}

.apexcharts-tooltip-marker {
  display: inline-block;
  position: relative;
  width: 16px;
  height: 16px;
  font-size: 16px;
  line-height: 16px;
  margin-right: 4px;
  text-align: center;
  vertical-align: middle;
  color: inherit;
}

.apexcharts-tooltip-marker::before {
  content: "";
  display: inline-block;
  width: 100%;
  text-align: center;
  color: currentcolor;
  text-rendering: optimizeLegibility;
  -webkit-font-smoothing: antialiased;
  font-size: 26px;
  font-family: Arial, Helvetica, sans-serif;
  line-height: 14px;
  font-weight: 900;
}

.apexcharts-tooltip-marker[shape="circle"]::before {
  content: "\25CF";
}

.apexcharts-tooltip-marker[shape="square"]::before,
.apexcharts-tooltip-marker[shape="rect"]::before {
  content: "\25A0";
  transform: translate(-1px, -2px);
}

.apexcharts-tooltip-marker[shape="line"]::before {
  content: "\2500";
}

.apexcharts-tooltip-marker[shape="diamond"]::before {
  content: "\25C6";
  font-size: 28px;
}

.apexcharts-tooltip-marker[shape="triangle"]::before {
  content: "\25B2";
  font-size: 22px;
}

.apexcharts-tooltip-marker[shape="cross"]::before {
  content: "\2715";
  font-size: 18px;
}

.apexcharts-tooltip-marker[shape="plus"]::before {
  content: "\2715";
  transform: rotate(45deg) translate(-1px, -1px);
  font-size: 18px;
}

.apexcharts-tooltip-marker[shape="star"]::before {
  content: "\2605";
  font-size: 18px;
}

.apexcharts-tooltip-marker[shape="sparkle"]::before {
  content: "\2726";
  font-size: 20px;
}

.apexcharts-tooltip-series-group {
  padding: 0 10px;
  display: none;
  text-align: left;
  justify-content: left;
  align-items: center
}

.apexcharts-tooltip-series-group.apexcharts-active .apexcharts-tooltip-marker {
  opacity: 1
}

.apexcharts-tooltip-series-group.apexcharts-active,
.apexcharts-tooltip-series-group:last-child {
  padding-bottom: 4px
}

.apexcharts-tooltip-y-group {
  padding: 6px 0 5px
}

.apexcharts-custom-tooltip,
.apexcharts-tooltip-box {
  padding: 4px 8px
}

.apexcharts-tooltip-boxPlot {
  display: flex;
  flex-direction: column-reverse
}

.apexcharts-tooltip-box>div {
  margin: 4px 0
}

.apexcharts-tooltip-box span.value {
  font-weight: 700
}

.apexcharts-tooltip-rangebar {
  padding: 5px 8px
}

.apexcharts-tooltip-rangebar .category {
  font-weight: 600;
  color: #777
}

.apexcharts-tooltip-rangebar .series-name {
  font-weight: 700;
  display: block;
  margin-bottom: 5px
}

.apexcharts-xaxistooltip,
.apexcharts-yaxistooltip {
  opacity: 0;
  pointer-events: none;
  color: #373d3f;
  font-size: 13px;
  text-align: center;
  border-radius: 2px;
  position: absolute;
  z-index: 10;
  background: #eceff1;
  border: 1px solid #90a4ae
}

.apexcharts-xaxistooltip {
  padding: 9px 10px;
  transition: .15s ease all
}

.apexcharts-xaxistooltip.apexcharts-theme-dark {
  background: rgba(0, 0, 0, .7);
  border: 1px solid rgba(0, 0, 0, .5);
  color: #fff
}

.apexcharts-xaxistooltip:after,
.apexcharts-xaxistooltip:before {
  left: 50%;
  border: solid transparent;
  content: " ";
  height: 0;
  width: 0;
  position: absolute;
  pointer-events: none
}

.apexcharts-xaxistooltip:after {
  border-color: transparent;
  border-width: 6px;
  margin-left: -6px
}

.apexcharts-xaxistooltip:before {
  border-color: transparent;
  border-width: 7px;
  margin-left: -7px
}

.apexcharts-xaxistooltip-bottom:after,
.apexcharts-xaxistooltip-bottom:before {
  bottom: 100%
}

.apexcharts-xaxistooltip-top:after,
.apexcharts-xaxistooltip-top:before {
  top: 100%
}

.apexcharts-xaxistooltip-bottom:after {
  border-bottom-color: #eceff1
}

.apexcharts-xaxistooltip-bottom:before {
  border-bottom-color: #90a4ae
}

.apexcharts-xaxistooltip-bottom.apexcharts-theme-dark:after,
.apexcharts-xaxistooltip-bottom.apexcharts-theme-dark:before {
  border-bottom-color: rgba(0, 0, 0, .5)
}

.apexcharts-xaxistooltip-top:after {
  border-top-color: #eceff1
}

.apexcharts-xaxistooltip-top:before {
  border-top-color: #90a4ae
}

.apexcharts-xaxistooltip-top.apexcharts-theme-dark:after,
.apexcharts-xaxistooltip-top.apexcharts-theme-dark:before {
  border-top-color: rgba(0, 0, 0, .5)
}

.apexcharts-xaxistooltip.apexcharts-active {
  opacity: 1;
  transition: .15s ease all
}

.apexcharts-yaxistooltip {
  padding: 4px 10px
}

.apexcharts-yaxistooltip.apexcharts-theme-dark {
  background: rgba(0, 0, 0, .7);
  border: 1px solid rgba(0, 0, 0, .5);
  color: #fff
}

.apexcharts-yaxistooltip:after,
.apexcharts-yaxistooltip:before {
  top: 50%;
  border: solid transparent;
  content: " ";
  height: 0;
  width: 0;
  position: absolute;
  pointer-events: none
}

.apexcharts-yaxistooltip:after {
  border-color: transparent;
  border-width: 6px;
  margin-top: -6px
}

.apexcharts-yaxistooltip:before {
  border-color: transparent;
  border-width: 7px;
  margin-top: -7px
}

.apexcharts-yaxistooltip-left:after,
.apexcharts-yaxistooltip-left:before {
  left: 100%
}

.apexcharts-yaxistooltip-right:after,
.apexcharts-yaxistooltip-right:before {
  right: 100%
}

.apexcharts-yaxistooltip-left:after {
  border-left-color: #eceff1
}

.apexcharts-yaxistooltip-left:before {
  border-left-color: #90a4ae
}

.apexcharts-yaxistooltip-left.apexcharts-theme-dark:after,
.apexcharts-yaxistooltip-left.apexcharts-theme-dark:before {
  border-left-color: rgba(0, 0, 0, .5)
}

.apexcharts-yaxistooltip-right:after {
  border-right-color: #eceff1
}

.apexcharts-yaxistooltip-right:before {
  border-right-color: #90a4ae
}

.apexcharts-yaxistooltip-right.apexcharts-theme-dark:after,
.apexcharts-yaxistooltip-right.apexcharts-theme-dark:before {
  border-right-color: rgba(0, 0, 0, .5)
}

.apexcharts-yaxistooltip.apexcharts-active {
  opacity: 1
}

.apexcharts-yaxistooltip-hidden {
  display: none
}

.apexcharts-xcrosshairs,
.apexcharts-ycrosshairs {
  pointer-events: none;
  opacity: 0;
  transition: .15s ease all
}

.apexcharts-xcrosshairs.apexcharts-active,
.apexcharts-ycrosshairs.apexcharts-active {
  opacity: 1;
  transition: .15s ease all
}

.apexcharts-ycrosshairs-hidden {
  opacity: 0
}

.apexcharts-selection-rect {
  cursor: move
}

.svg_select_shape {
  stroke-width: 1;
  stroke-dasharray: 10 10;
  stroke: black;
  stroke-opacity: 0.1;
  pointer-events: none;
  fill: none;
}

.svg_select_handle {
  stroke-width: 3;
  stroke: black;
  fill: none;
}

.svg_select_handle_r {
  cursor: e-resize;
}

.svg_select_handle_l {
  cursor: w-resize;
}

.apexcharts-svg.apexcharts-zoomable.hovering-zoom {
  cursor: crosshair
}

.apexcharts-svg.apexcharts-zoomable.hovering-pan {
  cursor: move
}

.apexcharts-menu-icon,
.apexcharts-pan-icon,
.apexcharts-reset-icon,
.apexcharts-selection-icon,
.apexcharts-toolbar-custom-icon,
.apexcharts-zoom-icon,
.apexcharts-zoomin-icon,
.apexcharts-zoomout-icon {
  cursor: pointer;
  width: 20px;
  height: 20px;
  line-height: 24px;
  color: #6e8192;
  text-align: center
}

.apexcharts-menu-icon svg,
.apexcharts-reset-icon svg,
.apexcharts-zoom-icon svg,
.apexcharts-zoomin-icon svg,
.apexcharts-zoomout-icon svg {
  fill: #6e8192
}

.apexcharts-selection-icon svg {
  fill: #444;
  transform: scale(.76)
}

.apexcharts-theme-dark .apexcharts-menu-icon svg,
.apexcharts-theme-dark .apexcharts-pan-icon svg,
.apexcharts-theme-dark .apexcharts-reset-icon svg,
.apexcharts-theme-dark .apexcharts-selection-icon svg,
.apexcharts-theme-dark .apexcharts-toolbar-custom-icon svg,
.apexcharts-theme-dark .apexcharts-zoom-icon svg,
.apexcharts-theme-dark .apexcharts-zoomin-icon svg,
.apexcharts-theme-dark .apexcharts-zoomout-icon svg {
  fill: #f3f4f5
}

.apexcharts-canvas .apexcharts-reset-zoom-icon.apexcharts-selected svg,
.apexcharts-canvas .apexcharts-selection-icon.apexcharts-selected svg,
.apexcharts-canvas .apexcharts-zoom-icon.apexcharts-selected svg {
  fill: #008ffb
}

.apexcharts-theme-light .apexcharts-menu-icon:hover svg,
.apexcharts-theme-light .apexcharts-reset-icon:hover svg,
.apexcharts-theme-light .apexcharts-selection-icon:not(.apexcharts-selected):hover svg,
.apexcharts-theme-light .apexcharts-zoom-icon:not(.apexcharts-selected):hover svg,
.apexcharts-theme-light .apexcharts-zoomin-icon:hover svg,
.apexcharts-theme-light .apexcharts-zoomout-icon:hover svg {
  fill: #333
}

.apexcharts-menu-icon,
.apexcharts-selection-icon {
  position: relative
}

.apexcharts-reset-icon {
  margin-left: 5px
}

.apexcharts-menu-icon,
.apexcharts-reset-icon,
.apexcharts-zoom-icon {
  transform: scale(.85)
}

.apexcharts-zoomin-icon,
.apexcharts-zoomout-icon {
  transform: scale(.7)
}

.apexcharts-zoomout-icon {
  margin-right: 3px
}

.apexcharts-pan-icon {
  transform: scale(.62);
  position: relative;
  left: 1px;
  top: 0
}

.apexcharts-pan-icon svg {
  fill: #fff;
  stroke: #6e8192;
  stroke-width: 2
}

.apexcharts-pan-icon.apexcharts-selected svg {
  stroke: #008ffb
}

.apexcharts-pan-icon:not(.apexcharts-selected):hover svg {
  stroke: #333
}

.apexcharts-toolbar {
  position: absolute;
  z-index: 11;
  max-width: 176px;
  text-align: right;
  border-radius: 3px;
  padding: 0 6px 2px;
  display: flex;
  justify-content: space-between;
  align-items: center
}

.apexcharts-menu {
  background: #fff;
  position: absolute;
  top: 100%;
  border: 1px solid #ddd;
  border-radius: 3px;
  padding: 3px;
  right: 10px;
  opacity: 0;
  min-width: 110px;
  transition: .15s ease all;
  pointer-events: none
}

.apexcharts-menu.apexcharts-menu-open {
  opacity: 1;
  pointer-events: all;
  transition: .15s ease all
}

.apexcharts-menu-item {
  padding: 6px 7px;
  font-size: 12px;
  cursor: pointer
}

.apexcharts-theme-light .apexcharts-menu-item:hover {
  background: #eee
}

.apexcharts-theme-dark .apexcharts-menu {
  background: rgba(0, 0, 0, .7);
  color: #fff
}

@media screen and (min-width:768px) {
  .apexcharts-canvas:hover .apexcharts-toolbar {
    opacity: 1
  }
}

.apexcharts-canvas .apexcharts-element-hidden,
.apexcharts-datalabel.apexcharts-element-hidden,
.apexcharts-hide .apexcharts-series-points {
  opacity: 0;
}

.apexcharts-hidden-element-shown {
  opacity: 1;
  transition: 0.25s ease all;
}

.apexcharts-datalabel,
.apexcharts-datalabel-label,
.apexcharts-datalabel-value,
.apexcharts-datalabels,
.apexcharts-pie-label {
  cursor: default;
  pointer-events: none
}

.apexcharts-pie-label-delay {
  opacity: 0;
  animation-name: opaque;
  animation-duration: .3s;
  animation-fill-mode: forwards;
  animation-timing-function: ease
}

.apexcharts-radialbar-label {
  cursor: pointer;
}

.apexcharts-annotation-rect,
.apexcharts-area-series .apexcharts-area,
.apexcharts-gridline,
.apexcharts-line,
.apexcharts-point-annotation-label,
.apexcharts-radar-series path:not(.apexcharts-marker),
.apexcharts-radar-series polygon,
.apexcharts-toolbar svg,
.apexcharts-tooltip .apexcharts-marker,
.apexcharts-xaxis-annotation-label,
.apexcharts-yaxis-annotation-label,
.apexcharts-zoom-rect,
.no-pointer-events {
  pointer-events: none
}

.apexcharts-tooltip-active .apexcharts-marker {
  transition: .15s ease all
}

.apexcharts-radar-series .apexcharts-yaxis {
  pointer-events: none;
}

.resize-triggers {
  animation: 1ms resizeanim;
  visibility: hidden;
  opacity: 0;
  height: 100%;
  width: 100%;
  overflow: hidden
}

.contract-trigger:before,
.resize-triggers,
.resize-triggers>div {
  content: " ";
  display: block;
  position: absolute;
  top: 0;
  left: 0
}

.resize-triggers>div {
  height: 100%;
  width: 100%;
  background: #eee;
  overflow: auto
}

.contract-trigger:before {
  overflow: hidden;
  width: 200%;
  height: 200%
}

.apexcharts-bar-goals-markers {
  pointer-events: none
}

.apexcharts-bar-shadows {
  pointer-events: none
}

.apexcharts-rangebar-goals-markers {
  pointer-events: none
}

.apexcharts-disable-transitions * {
  transition: none !important;
}</style></head>

<body class="DEFAULT_THEME  bg-white dark:bg-dark">

	<main>
		<!--start the project-->
		<div id="main-wrapper" class="flex">

			<aside id="application-sidebar-brand" class="hs-overlay hs-overlay-open:translate-x-0 -translate-x-full xl:rtl:-translate-x-0 rtl:translate-x-full  left-0 rtl:left-auto rtl:right-0 transform hidden xl:block xl:translate-x-0 xl:end-auto xl:bottom-0 fixed top-0 with-vertical  left-sidebar transition-all duration-300 h-screen z-20 flex-shrink-0 border-r rtl:border-l rtl:border-r-0 w-[270px] border-border dark:border-darkborder bg-white dark:bg-dark">
				<!-- ---------------------------------- -->
<!-- Start Vertical Layout Sidebar -->
<!-- ---------------------------------- -->
<div class="py-5 px-5 flex justify-between">
  <div class="brand-logo d-flex align-items-center justify-center">
  <a href="./index.html" class="text-nowrap logo-img">
    <img src="./assets/images/logos/dark-logo.svg" class="dark:hidden block rtl:hidden" alt="Logo-Dark">
    <img src="./assets/images/logos/light-logo.svg" class="dark:block hidden rtl:hidden rtl:dark:hidden" alt="Logo-light">

    <img src="./assets/images/logos/dark-logo-rtl.svg" class="dark:hidden hidden rtl:block rtl:dark:hidden" alt="Logo-Dark">
    <img src="./assets/images/logos/light-logo-rtl.svg" class="dark:hidden hidden rtl:hidden rtl:dark:block" alt="Logo-light">
  </a>
</div>
</div>
<div class="scroll-sidebar simplebar-scrollable-y" data-simplebar="init"><div class="simplebar-wrapper" style="margin: 0px;"><div class="simplebar-height-auto-observer-wrapper"><div class="simplebar-height-auto-observer"></div></div><div class="simplebar-mask"><div class="simplebar-offset" style="right: 0px; bottom: 0px;"><div class="simplebar-content-wrapper" tabindex="0" role="region" aria-label="scrollable content" style="height: 100%; overflow: hidden scroll;"><div class="simplebar-content" style="padding: 0px;">
  <div class="px-6 mt-8 mini-layout" data-te-sidenav-menu-ref="">
    <nav class="hs-accordion-group w-full flex flex-col">
      <ul data-te-sidenav-menu-ref="" id="sidebarnav">
        <div class="caption">
          <iconify-icon icon="solar:menu-dots-bold" class="nav-small-cap-icon text-lg hidden text-center leading-[16px]"></iconify-icon>
          <span class="hide-menu">Home</span>
        </div>

        <!---Dashboard Menu---->
        <li class="sidebar-item">
          <a class="sidebar-link dark-sidebar-link  
           active activemenu dark:text-white " href="./index.html">
            <iconify-icon icon="solar:widget-linear" class="shrink-0 text-xl"></iconify-icon>
            <span class="hide-menu shrink-0">Modern</span>
          </a>
        </li>

        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/index2.html">
            <iconify-icon icon="solar:cart-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">eCommerce</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>

        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/index3.html">
            <iconify-icon icon="solar:music-note-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Music</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>

        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/index4.html">
            <iconify-icon icon="solar:chart-linear" class="text-xl shrink-0"></iconify-icon>
            <span class="hide-menu shrink-0">General</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>


        <!---Frontend Pages---->
        <li class="hs-accordion sidebar-item " id="blog-accordion">
          <a class="hs-accordion-toggle sidebar-link dropdown-menu-link  ">
            <iconify-icon icon="solar:home-angle-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu">Frontend Pages</span>
            <span class="hide-menu ms-auto flex items-center">
              <iconify-icon icon="solar:alt-arrow-down-linear" class="text-lg ms-auto  hs-accordion-active:hidden"></iconify-icon>
              <iconify-icon icon="solar:alt-arrow-up-linear" class="text-lg ms-auto hs-accordion-active:block ml-auto hidden z-10 relative"></iconify-icon>
            </span>
          </a>

          <div id="blog-accordion" class="hs-accordion-content ">
            <ul class="">
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/frontend-homepage.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Homepage</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/frontend-aboutpage.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">About Us</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/frontend-blogpage.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Blog</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/frontend-blogdetailpage.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Blog Detail</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/frontend-portfoliopage.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Portfolio</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/frontend-pricingpage.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Pricing</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/frontend-contactpage.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Contact</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <!---Ui Elements---->
        <div class="caption mt-8">
          <iconify-icon icon="solar:menu-dots-bold" class="nav-small-cap-icon"></iconify-icon>
          <span class="hide-menu">UI</span>
        </div>

        <li class="hs-accordion  sidebar-item  " id="ui-elements">
          <a class="hs-accordion-toggle sidebar-link dropdown-menu-link  ">
            <iconify-icon icon="solar:share-circle-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu">Ui Elements</span>
            <span class="hide-menu ms-auto flex items-center">
              <iconify-icon icon="solar:alt-arrow-down-linear" class="text-lg ms-auto  hs-accordion-active:hidden"></iconify-icon>
              <iconify-icon icon="solar:alt-arrow-up-linear" class="text-lg ms-auto hs-accordion-active:block ml-auto hidden z-10 relative"></iconify-icon>
            </span>
          </a>
          <div id="ui-elements" class="hs-accordion-content ">
            <ul class="">
              <li class="pl-4 pr-3">
                <a class="dropdown-submenu-link " href="./ui-badge.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Badge</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a class="dropdown-submenu-link " href="./ui-button.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Button</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a class="dropdown-submenu-link " href="./ui-lists.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Lists</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a class="dropdown-submenu-link " href="./ui-typography.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Typography</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a class="dropdown-submenu-link " href="./ui-tooltip-popover.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Tooltip &amp; Popover</span>
                </a>
              </li>

              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-breadcrumb.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Breadcrumb</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-accordion.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Accordion</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-carousel.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Carousel</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-chat-bubbles.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Chat Bubbles</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-dropdowns.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Dropdowns</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-datepicker.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">DatePicker</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-devices.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Devices</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-grid.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Grid</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-link.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Link</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-modals.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Modals</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-notification.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Notification</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-offcanvas.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Offcanvas</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-progressbar.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Progressbar</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-pagination.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Pagination</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-ratings.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Ratings</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-scrollspy.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Scrollspy</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-spinner.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Spinner</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-stepper.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Stepper</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-skeleton.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Skeleton</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-tab.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Tab</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-timeline.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Timeline</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-toasts.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Toasts</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <li class="hs-accordion  sidebar-item  " id="ui-card">
          <a class="hs-accordion-toggle sidebar-link dropdown-menu-link  ">
            <iconify-icon icon="solar:bookmark-square-minimalistic-linear" class="text-xl shrink-0"></iconify-icon>
            <span class="hide-menu">Cards</span>
            <span class="hide-menu ms-auto flex items-center">
              <iconify-icon icon="solar:alt-arrow-down-linear" class="text-lg ms-auto  hs-accordion-active:hidden"></iconify-icon>
              <iconify-icon icon="solar:alt-arrow-up-linear" class="text-lg ms-auto hs-accordion-active:block ml-auto hidden z-10 relative"></iconify-icon>
            </span>
          </a>
          <div id="ui-card" class="hs-accordion-content ">
            <ul class="">
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-cards.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Basic Cards</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-card-customs.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Custom Cards</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/ui-card-weather.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Weather Cards</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <!---Apps Menu---->
        <div class="caption mt-8">
          <iconify-icon icon="solar:menu-dots-bold" class="nav-small-cap-icon"></iconify-icon>
          <span class="hide-menu">apps</span>
        </div>

        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/app-calendar.html">
            <iconify-icon icon="solar:calendar-mark-linear" class="text-xl shrink-0"></iconify-icon>
            <span class="hide-menu shrink-0">Calendar</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/app-kanban.html">
            <iconify-icon icon="solar:clapperboard-edit-linear" class="text-xl shrink-0"></iconify-icon>
            <span class="hide-menu shrink-0">Kanban</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/app-chat.html">
            <iconify-icon icon="solar:chat-round-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Chat</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/app-email.html">
            <iconify-icon icon="solar:letter-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Email</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/app-notes.html">
            <iconify-icon icon="solar:document-text-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Notes</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>

        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/app-contact.html">
            <iconify-icon icon="solar:iphone-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Contact
              Table</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/app-contact2.html">
            <iconify-icon icon="solar:phone-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Contact
              List</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/app-invoice.html">
            <iconify-icon icon="solar:bill-list-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Invoice</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/page-user-profile.html">
            <iconify-icon icon="solar:shield-user-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">User
              Profile</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>

        <li class="hs-accordion sidebar-item " id="blog-accordion">
          <a class="hs-accordion-toggle sidebar-link dropdown-menu-link  ">
            <iconify-icon icon="solar:widget-4-linear" class="text-xl shrink-0"></iconify-icon>
            <span class="hide-menu">Blog</span>
            <span class="hide-menu ms-auto flex items-center">
              <iconify-icon icon="solar:alt-arrow-down-linear" class="text-lg ms-auto  hs-accordion-active:hidden"></iconify-icon>
              <iconify-icon icon="solar:alt-arrow-up-linear" class="text-lg ms-auto hs-accordion-active:block ml-auto hidden z-10 relative"></iconify-icon>
            </span>
          </a>

          <div id="blog-accordion" class="hs-accordion-content ">
            <ul class="">
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/blog-posts.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Posts</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/blog-detail.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Details</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <li class="hs-accordion sidebar-item " id="ecom-accordion">
          <a class="hs-accordion-toggle sidebar-link dropdown-menu-link  ">
            <iconify-icon icon="solar:cart-5-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu">Ecommerce</span>
            <span class="hide-menu ms-auto flex items-center">
              <iconify-icon icon="solar:alt-arrow-down-linear" class="text-lg ms-auto  hs-accordion-active:hidden"></iconify-icon>
              <iconify-icon icon="solar:alt-arrow-up-linear" class="text-lg ms-auto hs-accordion-active:block ml-auto hidden z-10 relative"></iconify-icon>
            </span>
          </a>

          <div id="ecom-accordion" class="hs-accordion-content ">
            <ul class="">
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/eco-shop.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Shop</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/eco-shop-detail.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Details</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/eco-product-list.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">List</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/eco-checkout.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Checkout</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <!---Pages---->
        <div class="caption mt-8">
          <iconify-icon icon="solar:menu-dots-bold" class="nav-small-cap-icon"></iconify-icon>
          <span class="hide-menu">Pages</span>
        </div>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/page-pricing.html">
            <iconify-icon icon="solar:dollar-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Pricing</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/page-faq.html">
            <iconify-icon icon="solar:question-circle-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">FAQ</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/page-account-settings.html">
            <iconify-icon icon="solar:settings-minimalistic-linear" class="text-xl shrink-0"></iconify-icon>
            <span class="hide-menu shrink-0">Account
              Setting</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/landingpage/index.html">
            <iconify-icon icon="solar:notes-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Landing
              Page</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>
        <li class="hs-accordion sidebar-item " id="widgets">
          <a class="hs-accordion-toggle sidebar-link dropdown-menu-link  ">
            <iconify-icon icon="solar:widget-2-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu">Widgets</span>
            <span class="hide-menu ms-auto flex items-center">
              <iconify-icon icon="solar:alt-arrow-down-linear" class="text-lg ms-auto  hs-accordion-active:hidden"></iconify-icon>
              <iconify-icon icon="solar:alt-arrow-up-linear" class="text-lg ms-auto hs-accordion-active:block ml-auto hidden z-10 relative"></iconify-icon>
            </span>
          </a>

          <div id="widgets" class="hs-accordion-content ">
            <ul class="">
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/widgets-cards.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Cards</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/widgets-banners.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Banner</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/widgets-charts.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Chart</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/widgets-feeds.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Feeds Widgets</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/widgets-apps.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Apps Widgets</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/widgets-data.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Data Widgets</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
            </ul>
          </div>
        </li>


        <!---Form Elements---->
        <div class="caption mt-8">
          <iconify-icon icon="solar:menu-dots-bold" class="nav-small-cap-icon"></iconify-icon>
          <span class="hide-menu">FORMS</span>
        </div>

        <li class="hs-accordion  sidebar-item   " id="form-elements">
          <a class="hs-accordion-toggle sidebar-link dropdown-menu-link  ">
            <iconify-icon icon="solar:password-minimalistic-input-linear" class="text-xl shrink-0"></iconify-icon>
            <span class="hide-menu">Form Elements</span>
            <span class="hide-menu ms-auto flex items-center">
              <iconify-icon icon="solar:alt-arrow-down-linear" class="text-lg ms-auto  hs-accordion-active:hidden"></iconify-icon>
              <iconify-icon icon="solar:alt-arrow-up-linear" class="text-lg ms-auto hs-accordion-active:block ml-auto hidden z-10 relative"></iconify-icon>
            </span>
          </a>
          <div id="form-elements" class="hs-accordion-content ">
            <ul class="">
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/form-inputs.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Forms Input</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/form-input-groups.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Input Groups</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/form-checkbox-radio.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Checkbox &amp; Radios</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/form-input-grid.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Input Grid</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/form-input-number.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Input Number</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/form-advanced-password.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Advanced Pwd</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
            </ul>
          </div>
        </li>


        <!---Table Elements---->
        <div class="caption mt-8">
          <iconify-icon icon="solar:menu-dots-bold" class="nav-small-cap-icon"></iconify-icon>
          <span class="hide-menu">TABLES</span>
        </div>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/table-basic.html">
            <iconify-icon icon="solar:bedside-table-2-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Basic
              Table</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/table-layout-highlighted.html">
            <iconify-icon icon="solar:bedside-table-3-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Highlighted
            </span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/table-miscellaneous.html">
            <iconify-icon icon="solar:bedside-table-4-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Miscellaneous</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/table-editable.html">
            <iconify-icon icon="solar:bedside-table-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Editable
            </span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>

        <!---DataTable ---->
        <div class="caption mt-8">
          <iconify-icon icon="solar:menu-dots-bold" class="nav-small-cap-icon"></iconify-icon>
          <span class="hide-menu">DATA TABLES</span>
        </div>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/table-datatable-basic.html">
            <iconify-icon icon="solar:database-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Basic Data
              Table</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>


        <!---Apexchart---->
        <div class="caption mt-8">
          <iconify-icon icon="solar:menu-dots-bold" class="nav-small-cap-icon"></iconify-icon>
          <span class="hide-menu">CHARTS</span>
        </div>

        <li class="hs-accordion sidebar-item " id="charts">
          <a class="hs-accordion-toggle sidebar-link dropdown-menu-link  ">
            <iconify-icon icon="solar:chart-square-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu">Apex Charts</span>
            <span class="hide-menu ms-auto flex items-center">
              <iconify-icon icon="solar:alt-arrow-down-linear" class="text-lg ms-auto  hs-accordion-active:hidden"></iconify-icon>
              <iconify-icon icon="solar:alt-arrow-up-linear" class="text-lg ms-auto hs-accordion-active:block ml-auto hidden z-10 relative"></iconify-icon>
            </span>
          </a>

          <div id="charts" class="hs-accordion-content ">
            <ul class="">
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/chart-apex-line.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Line Chart</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/chart-apex-area.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Area Chart</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/chart-apex-bar.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Bar Chart</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/chart-apex-pie.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Pie Chart</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/chart-apex-radial.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Radial Chart</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/chart-apex-radar.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Radar Chart</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
            </ul>
          </div>
        </li>


        <!---Icons---->
        <div class="caption mt-8">
          <iconify-icon icon="solar:menu-dots-bold" class="nav-small-cap-icon"></iconify-icon>
          <span class="hide-menu">Icons</span>
        </div>
        <li class="sidebar-item">
          <a class="sidebar-link dark-sidebar-link  
        " href="./sample-page.html">
            <iconify-icon icon="solar:planet-3-linear" class="text-xl shrink-0"></iconify-icon>
            <span class="hide-menu shrink-0">Sample Page</span>
          </a>
        </li>

        <li class="sidebar-item">
          <a class="sidebar-link dark-sidebar-link  
        " href="./icon-solar.html">
            <iconify-icon icon="solar:sticker-smile-circle-2-linear" class="text-xl shrink-0"></iconify-icon>
            <span class="hide-menu shrink-0">Solar</span>
          </a>
        </li>

        <!---Auth Pages---->
        <div class="caption mt-8">
          <iconify-icon icon="solar:menu-dots-bold" class="nav-small-cap-icon"></iconify-icon>
          <span class="hide-menu">AUTH</span>
        </div>
        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/authentication-error.html">
            <iconify-icon icon="solar:bug-minimalistic-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Error</span>
            <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
          </a>
        </li>

        <li class="hs-accordion sidebar-item " id="auth-login">
          <a class="hs-accordion-toggle sidebar-link dropdown-menu-link  ">
            <iconify-icon icon="solar:lock-keyhole-minimalistic-linear" class="text-xl shrink-0"></iconify-icon>
            <span class="hide-menu">Login</span>
            <span class="hide-menu ms-auto flex items-center">
              <iconify-icon icon="solar:alt-arrow-down-linear" class="text-lg ms-auto  hs-accordion-active:hidden"></iconify-icon>
              <iconify-icon icon="solar:alt-arrow-up-linear" class="text-lg ms-auto hs-accordion-active:block ml-auto hidden z-10 relative"></iconify-icon>
            </span>
          </a>

          <div id="auth-login" class="hs-accordion-content ">
            <ul class="">
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/authentication-login.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Side Login</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a class="dropdown-submenu-link " href="./authentication-login.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Boxed Login</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <li class="hs-accordion sidebar-item " id="auth-register">
          <a class="hs-accordion-toggle sidebar-link dropdown-menu-link  ">
            <iconify-icon icon="solar:user-plus-rounded-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu">Register</span>
            <span class="hide-menu ms-auto flex items-center">
              <iconify-icon icon="solar:alt-arrow-down-linear" class="text-lg ms-auto  hs-accordion-active:hidden"></iconify-icon>
              <iconify-icon icon="solar:alt-arrow-up-linear" class="text-lg ms-auto hs-accordion-active:block ml-auto hidden z-10 relative"></iconify-icon>
            </span>
          </a>

          <div id="auth-register" class="hs-accordion-content ">
            <ul class="">
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/authentication-register.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Side Register</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a class="dropdown-submenu-link " href="./authentication-register.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Boxed Register</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <li class="hs-accordion sidebar-item" id="auth-forgot">
          <a class="hs-accordion-toggle sidebar-link dropdown-menu-link  ">
            <iconify-icon icon="solar:password-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu">Forgot Password</span>
            <span class="hide-menu ms-auto flex items-center">
              <iconify-icon icon="solar:alt-arrow-down-linear" class="text-lg ms-auto  hs-accordion-active:hidden"></iconify-icon>
              <iconify-icon icon="solar:alt-arrow-up-linear" class="text-lg ms-auto hs-accordion-active:block ml-auto hidden z-10 relative"></iconify-icon>
            </span>
          </a>

          <div id="auth-forgot" class="hs-accordion-content ">
            <ul class="">
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/authentication-forgot-password.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Side Forgot Password</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/authentication-forgot-password2.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Boxed Forgot Password</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <li class="hs-accordion sidebar-item" id="auth-twostep">
          <a class="hs-accordion-toggle sidebar-link dropdown-menu-link  ">
            <iconify-icon icon="solar:siderbar-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu">Two Steps</span>
            <span class="hide-menu ms-auto flex items-center">
              <iconify-icon icon="solar:alt-arrow-down-linear" class="text-lg ms-auto  hs-accordion-active:hidden"></iconify-icon>
              <iconify-icon icon="solar:alt-arrow-up-linear" class="text-lg ms-auto hs-accordion-active:block ml-auto hidden z-10 relative"></iconify-icon>
            </span>
          </a>

          <div id="auth-twostep" class="hs-accordion-content ">
            <ul class="">
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/authentication-two-steps.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Side Two Steps</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
              <li class="pl-4 pr-3">
                <a target="_blank" class="dropdown-submenu-link " href="https://demos.tailwind-admin.com/html/dist/main/authentication-two-steps2.html">
                  <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                  <span class="hide-menu">Boxed Two Steps</span>
                  <span class="ms-auto bg-lightsecondary text-secondary rounded-full px-2 text-[10px] leading-2.5 py-1 hide-menu">Pro</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <li class="sidebar-item">
          <a target="_blank" class="sidebar-link dark-sidebar-link  
          " href="https://demos.tailwind-admin.com/html/dist/main/authentication-maintenance.html">
            <iconify-icon icon="solar:settings-linear" class="text-xl shrink-0"></iconify-icon> <span class="hide-menu shrink-0">Maintenance</span>
          </a>
        </li>

        <div class="caption mt-8">
          <iconify-icon icon="solar:menu-dots-bold" class="nav-small-cap-icon text-lg hidden text-center leading-[16px]"></iconify-icon>
          <span class="hide-menu">OTHERS</span>
        </div>

        <li class="hs-accordion  sidebar-item  " id="users-accordion">
          <a class="hs-accordion-toggle sidebar-link dropdown-menu-link  ">
            <iconify-icon icon="solar:align-horizontal-center-linear" class="text-xl shrink-0"></iconify-icon>
            <span class="hide-menu">Menu Level </span>
            <span class="hide-menu ms-auto flex items-center">
              <iconify-icon icon="solar:alt-arrow-down-linear" class="text-lg ms-auto  hs-accordion-active:hidden"></iconify-icon>
              <iconify-icon icon="solar:alt-arrow-up-linear" class="text-lg ms-auto hs-accordion-active:block ml-auto hidden z-10 relative"></iconify-icon>
            </span>
          </a>

          <div id="users-accordion" class="hs-accordion-content ">
            <ul class="hs-accordion-group " data-hs-accordion-always-open="">
              <li class="hs-accordion pl-4 pr-3 py-1 transition-colors duration-150 text-link dark:text-darklink" id="users-accordion-sub-1">

                <ul class="">
                  <li class="">
                    <a class="dropdown-submenu-link" href="javascript:void(0)">
                      <iconify-icon icon="tabler:circle" class="shrink-0 text-xs me-3"></iconify-icon>
                      <span class="hide-menu">Level 1</span>
                    </a>
                  </li>
                </ul>

                <a class="hs-accordion-toggle py-2 w-full gap-2 flex dropdown-submenu-link" href="javascript:void(0)">
                  <iconify-icon icon="tabler:circle" class="shrink-0 me-3 text-xs"></iconify-icon>
                  <span class="hide-menu">Level 2</span>
                  <span class="hide-menu ms-auto flex items-center">
                    <iconify-icon icon="solar:alt-arrow-down-linear" class="shrink-0 text-lg ms-auto  hs-accordion-active:hidden"></iconify-icon>
                    <iconify-icon icon="solar:alt-arrow-up-linear" class="shrink-0 text-lg ms-auto hs-accordion-active:block ml-auto hidden z-10 relative"></iconify-icon>
                  </span>
                </a>

                <div id="users-accordion-sub-1" class="hs-accordion-content second-level">
                  <ul class="">
                    <li class="">
                      <a class="w-full py-2 flex gap-2  dropdown-submenu-link" href="javascript:void(0)">
                        <iconify-icon icon="tabler:circle" class="shrink-0 me-3 text-xs"></iconify-icon>
                        <span class="hide-menu">Level 2.1</span>
                      </a>
                    </li>
                    <li class="">
                      <a class="dropdown-submenu-link" href="javascript:void(0)">
                        <iconify-icon icon="tabler:circle" class="shrink-0  me-3 text-xs"></iconify-icon>
                        <span class="hide-menu">Level 2.2</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
            </ul>
          </div>
        </li>

        <li>
          <a class=" px-3 py-2 rounded-md text-link dark:text-darklink w-full flex items-center text-sm opacity-50" href="javascript:void(0)">
            <iconify-icon icon="solar:forbidden-circle-linear" class="shrink-0  me-3 text-xl"></iconify-icon>
            <span class="hide-menu">Disabled</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a class=" sidebar-link dark-sidebar-link  
           " href="javascript:void(0)">
            <span class="flex items-center">
              <iconify-icon icon="solar:star-linear" class="shrink-0 me-3 text-xl"></iconify-icon>
              <span class="hide-menu">Sub Caption <br>
                <p class="text-xs  opacity-80">This is The subtitle</p>
              </span>
            </span>
          </a>
        </li>
        <li class="sidebar-item">
          <a class=" sidebar-link dark-sidebar-link " href="javascript:void(0)">
            <iconify-icon icon="solar:medal-ribbons-star-linear" class="shrink-0 text-xl"></iconify-icon>
            <span class="hide-menu">Chip</span>
            <span class="ms-auto bg-primary text-white h-6 w-6 rounded-full text-xs flex  items-center justify-center hide-menu-flex">9</span>

          </a>
        </li>
        <li class="sidebar-item">
          <a class=" sidebar-link dark-sidebar-link  
           " href="javascript:void(0)">
            <iconify-icon icon="solar:smile-circle-linear" class="shrink-0 text-xl"></iconify-icon>
            <span class="hide-menu">Outlined</span>
            <span class="ms-auto text-primary outline-1 rounded-full outline-primary text-center px-2 text-xs py-1 hide-menu">outline</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a class=" sidebar-link dark-sidebar-link  
           " href="javascript:void(0)">
            <iconify-icon icon="solar:star-fall-minimalistic-2-linear" class="shrink-0 text-xl"></iconify-icon>
            <span class="hide-menu">External Link</span>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</div></div></div></div><div class="simplebar-placeholder" style="width: 269px; height: 2757px;"></div></div><div class="simplebar-track simplebar-horizontal" style="visibility: hidden;"><div class="simplebar-scrollbar" style="width: 0px; display: none;"></div></div><div class="simplebar-track simplebar-vertical" style="visibility: visible;"><div class="simplebar-scrollbar" style="height: 236px; display: block; transform: translate3d(0px, 0px, 0px);"></div></div></div>

<!-- Bottom User Profile -->
<div class="px-6 pt-6  bg-surface  dark:bg-dark-surface relative">
  <div class="bg-lightprimary flex items-center gap-3 rounded-lg p-5 mt-5">
    <div class="shrink-0">
      <h5 class="text-base font-semibold mb-2 leading-tight">
        Haven't <br> Account?
      </h5>
      <a href="https://tailwind-admin.com/#pricing" target="_blank" class="btn block">
        Get Pro
      </a>
    </div>
    <img src="./assets/images/background/rocket.png" alt="image" class="mt-[-40px] w-25 h-auto object-contain">
  </div>

</div>
<!-- </aside> -->
			</aside>
			<div class="page-wrapper w-full" role="main">
				<!--  Header Start -->
				<header class="sticky top-header top-0 inset-x-0 z-10 flex flex-wrap md:justify-start md:flex-nowrap text-sm bg-white dark:bg-dark ">
					<div class="with-vertical w-full"><div class="w-full mx-auto px-4 lg:py-4 py-3 lg:px-4" aria-label="Global">
  <div class="relative md:flex md:items-center md:justify-between">
    <div class="flex items-center gap-2">
          <div class="relative xl:hidden">
            <!-- Navigation Toggle -->
            <a class="text-2xl icon-hover cursor-pointer text-link dark:text-darklink sidebartoggler h-10 w-10 hover:text-primary light-dark-hoverbg flex justify-center items-center rounded-full" data-hs-overlay="#application-sidebar-brand" aria-controls="application-sidebar-brand" aria-label="Toggle navigation" aria-expanded="false">
              <iconify-icon icon="solar:hamburger-menu-linear" class="relative z-1"></iconify-icon>
            </a>
            <!-- End Navigation Toggle -->
          </div>

          <form class="relative hidden lg:flex">
            <input type="text" class="form-control ps-10" placeholder="Search...">
            <iconify-icon icon="solar:minimalistic-magnifer-linear" class="absolute inset-y-0 flex items-center text-lg ms-3"></iconify-icon>
          </form>

        </div><div class="hs-collapse  grow md:block">
      <div class="flex justify-between items-center">
        


        <div class="icon-nav items-center gap-2 flex">
          <div class="relative hidden lg:block group w-fit shadow-grid-shadow bg-[radial-gradient(100%_707.08%_at_0%_0%,#15CEBD_0%,#548AFE_33.82%,#E02FD6_72.12%,#FDB54E_100%)] p-0.5 rounded-full">
            <a href="https://tailwind-admin.com/#pricing" class="flex items-center gap-2.5 px-4 py-1.5 bg-white dark:bg-darkinfo rounded-full transition-all dark:hover:bg-[radial-gradient(100%_707.08%_at_0%_0%,#15CEBD36_0%,#548AFE36_33.82%,#E02FD636_72.12%,#FDB54E36_100%)] group-hover:bg-[radial-gradient(100%_707.08%_at_0%_0%,#15CEBD36_0%,#548AFE36_33.82%,#E02FD636_72.12%,#FDB54E36_100%)]">
              <p class="text-base font-semibold text-dark dark:text-white">Check Pro Version</p>
            </a>
          </div>

          <!-- Theme Toggle  -->
          <button type="button" class="hs-dark-mode-active:hidden icon-hover flex cursor-pointer hs-dark-mode group items-center font-medium hover:text-primary text-link dark:text-darklink h-10 w-10 light-dark-hoverbg  justify-center rounded-full" data-hs-theme-click-value="dark" id="dark-layout">
            <iconify-icon icon="solar:moon-linear" class="text-xl text-link dark:text-darklink relative hover:text-primary"></iconify-icon>
          </button>
          <button type="button" class="hs-dark-mode-active:flex cursor-pointer icon-hover hidden hs-dark-mode group  items-center  font-medium hover:text-primary text-link dark:text-darklink h-10 w-10 light-dark-hoverbg  justify-center rounded-full" data-hs-theme-click-value="light" id="light-layout">
            <iconify-icon icon="solar:sun-2-linear" class="text-xl text-link dark:text-darklink relative hover:text-primary"></iconify-icon>
          </button>

          <!-- Notifications DD -->
          <div class="hs-dropdown [--strategy:absolute] [--adaptive:none] sm:[--trigger:hover] sm:relative group/menu">
    <a id="hs-dropdown-hover-event-notification" class="relative hs-dropdown-toggle h-10 w-10 text-link dark:text-darklink cursor-pointer hover:bg-lightprimary  hover:text-primary dark:hover:bg-darkprimary flex justify-center items-center rounded-full group-hover/menu:bg-lightprimary group-hover/menu:text-primary">
        <iconify-icon icon="solar:bell-linear" class="text-xl relative z-1"></iconify-icon>
        <div class="absolute inline-flex items-center justify-center  text-white text-[11px] font-medium  bg-primary p-[5px] rounded-full -top-[-5px] right-1">
        </div>
    </a>
    <div class="card hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 right-0 rtl:right-auto rtl:left-0 mt-2 min-w-max top-auto w-full sm:w-[360px] z-2 hidden" aria-labelledby="hs-dropdown-hover-event-notification" role="menu" data-placement="bottom-end" style="margin: 0px;">
        <div class="flex items-center py-3 px-6 justify-between">

            <h3 class="mb-0 card-title">
                Notifications</h3>
        </div>
        <div class="message-body max-h-[300px]" data-simplebar="init"><div class="simplebar-wrapper" style="margin: 0px;"><div class="simplebar-height-auto-observer-wrapper"><div class="simplebar-height-auto-observer"></div></div><div class="simplebar-mask"><div class="simplebar-offset" style="right: 0px; bottom: 0px;"><div class="simplebar-content-wrapper" tabindex="0" role="region" aria-label="scrollable content" style="height: auto; overflow: hidden;"><div class="simplebar-content" style="padding: 0px;">
            <a href="javascript:void(0)" class="group flex items-center px-6 py-2 hover:bg-lightprimary">

                <div>
                    <h5 class="text-sm group-hover:text-primary">
                        Roman Joined the Team!
                    </h5>
                    <span class="text-xs">Congratulate him</span>
                </div>
            </a>
            <a href="javascript:void(0)" class="group flex items-center px-6 py-2 hover:bg-lightprimary">

                <div>
                    <h5 class="text-sm group-hover:text-primary">
                        New message
                    </h5>
                    <span class="text-xs">Salma sent you new message</span>
                </div>
            </a>
            <a href="javascript:void(0)" class="group flex items-center px-6 py-2 hover:bg-lightprimary">

                <div>
                    <h5 class="text-sm group-hover:text-primary">
                        Bianca sent payment
                    </h5>
                    <span class="text-xs">Check your earnings</span>
                </div>
            </a>
            <a href="javascript:void(0)" class="group flex items-center px-6 py-2 hover:bg-lightprimary">

                <div>
                    <h5 class="text-sm group-hover:text-primary">
                        Jolly completed tasks
                    </h5>
                    <span class="text-xs">Assign her new tasks</span>
                </div>
            </a>
            <a href="javascript:void(0)" class="group flex items-center px-6 py-2 hover:bg-lightprimary">

                <div>
                    <h5 class="text-sm group-hover:text-primary">
                        John received payment
                    </h5>
                    <span class="text-xs">$230 deducted from account</span>
                </div>
            </a>
        </div></div></div></div><div class="simplebar-placeholder" style="width: 0px; height: 0px;"></div></div><div class="simplebar-track simplebar-horizontal" style="visibility: hidden;"><div class="simplebar-scrollbar" style="width: 0px; display: none;"></div></div><div class="simplebar-track simplebar-vertical" style="visibility: hidden;"><div class="simplebar-scrollbar" style="height: 0px; display: none;"></div></div></div>
    </div>
</div> 
          <!-- Profile DD -->
          <div class="hs-dropdown [--strategy:absolute] [--adaptive:none] [--placement:top-left] sm:[--trigger:hover] sm:relative group/menu">
    <a id="hs-dropdown-hover-event-profile" class="relative hs-dropdown-toggle cursor-pointer align-middle rounded-full group-hover/menu:bg-lightprimary group-hover/menu:text-primary">
        <img class="object-cover w-9 h-9 rounded-full" src="./assets/images/profile/user-1.jpg" alt="" aria-hidden="true">
    </a>
    <div class="card hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 mt-2 min-w-50 top-auto right-0 rtl:right-auto rtl:left-0 w-full z-2 hidden" aria-labelledby="hs-dropdown-hover-event-profile" role="menu" data-placement="bottom-end" style="">
        <div class="p-1 space-y-0.5">
            <a class="flex items-center gap-x-2 py-2 px-3 rounded-lg text-sm font-medium hover:bg-lightprimary hover:text-primary focus:outline-hidden" href="#">
                <iconify-icon icon="solar:user-circle-linear" class="relative text-lg"></iconify-icon>
                My Profile
            </a>
            <a class="flex items-center gap-x-2 py-2 px-3 rounded-lg text-sm font-medium hover:bg-lightprimary hover:text-primary focus:outline-hidden" href="#">
                <iconify-icon icon="solar:user-id-linear" class="relative text-lg"></iconify-icon>
                My Account
            </a>
            <a class="flex items-center gap-x-2 py-2 px-3 rounded-lg text-sm font-medium hover:bg-lightprimary hover:text-primary focus:outline-hidden" href="#">
                <iconify-icon icon="solar:checklist-minimalistic-linear" class="relative text-lg"></iconify-icon>
                My Tasks
            </a>
        </div>
        <div class="p-4 border-t border-border dark:border-darkborder">
            <a href="./main/authentication-login.html" class="btn btn-outline-primary block w-full">
                Logout
            </a>
        </div>
    </div>
</div>
        </div>
      </div>
    </div>
  </div>

</div></div>
				</header>
				<!--  Header End -->

				<!-- Main Content -->
				<main class="max-w-full pt-6">
					<div class="container full-container py-5">

						<div class="relative flex items-center justify-between bg-lightsecondary rounded-lg p-6 mb-6">
							<div class="flex items-center gap-3">
								<div>
									<img src="./assets/images/profile/user-1.jpg" alt="user-img" class="w-[50px] h-[50px] rounded-full">
								</div>

								<div class="flex flex-col gap-0.5">
									<h5 class="text-lg font-semibold">Welcome back! John 👋</h5>
									<p class="text-link/80 dark:text-white/80">Check your reports</p>
								</div>
							</div>

							<div class="hidden sm:block absolute right-8 bottom-0">
								<img src="./assets/images/background/customer-support-img.png" alt="support-img" class="w-[145px] h-[95px]">
							</div>
						</div>

						<div class="grid grid-cols-12 gap-6">
							<!---Top Cards--->
							<div class="col-span-12">
								<div class="owl-carousel counter-carousel owl-theme owl-loaded owl-drag">
									
									
									
									
									
									
								<div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(-2112px, 0px, 0px); transition: 2s; width: 3380px;"><div class="owl-item cloned" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lightwarning dark:bg-darkwarning w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-briefcase.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-warning mb-1">
														Clients
													</p>
													<h5 class="text-lg font-semibold text-warning mb-0">3,650</h5>
												</div>
											</div>
										</div>
									</div></div><div class="owl-item cloned" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lightinfo dark:bg-darkinfo w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-mailbox.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-info mb-1">
														Projects
													</p>
													<h5 class="text-lg font-semibold text-info mb-0">356</h5>
												</div>
											</div>
										</div>
									</div></div><div class="owl-item cloned" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lighterror dark:bg-darkerror w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-favorites.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-error mb-1">
														Events
													</p>
													<h5 class="text-lg font-semibold text-error mb-0">696</h5>
												</div>
											</div>
										</div>
									</div></div><div class="owl-item cloned" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lightsuccess dark:bg-darksuccess w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-speech-bubble.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-success mb-1">
														Payroll
													</p>
													<h5 class="text-lg font-semibold text-success mb-0">$96k</h5>
												</div>
											</div>
										</div>
									</div></div><div class="owl-item cloned" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lightinfo dark:bg-darkinfo w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-connect.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-info mb-1">
														Reports
													</p>
													<h5 class="text-lg font-semibold text-info mb-0">59</h5>
												</div>
											</div>
										</div>
									</div></div><div class="owl-item" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lightprimary dark:bg-lightprimary w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-user-male.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-primary mb-1">
														Employees
													</p>
													<h5 class="text-lg font-semibold text-primary mb-0">96</h5>
												</div>
											</div>
										</div>
									</div></div><div class="owl-item" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lightwarning dark:bg-darkwarning w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-briefcase.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-warning mb-1">
														Clients
													</p>
													<h5 class="text-lg font-semibold text-warning mb-0">3,650</h5>
												</div>
											</div>
										</div>
									</div></div><div class="owl-item" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lightinfo dark:bg-darkinfo w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-mailbox.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-info mb-1">
														Projects
													</p>
													<h5 class="text-lg font-semibold text-info mb-0">356</h5>
												</div>
											</div>
										</div>
									</div></div><div class="owl-item" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lighterror dark:bg-darkerror w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-favorites.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-error mb-1">
														Events
													</p>
													<h5 class="text-lg font-semibold text-error mb-0">696</h5>
												</div>
											</div>
										</div>
									</div></div><div class="owl-item" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lightsuccess dark:bg-darksuccess w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-speech-bubble.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-success mb-1">
														Payroll
													</p>
													<h5 class="text-lg font-semibold text-success mb-0">$96k</h5>
												</div>
											</div>
										</div>
									</div></div><div class="owl-item active" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lightinfo dark:bg-darkinfo w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-connect.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-info mb-1">
														Reports
													</p>
													<h5 class="text-lg font-semibold text-info mb-0">59</h5>
												</div>
											</div>
										</div>
									</div></div><div class="owl-item cloned active" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lightprimary dark:bg-lightprimary w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-user-male.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-primary mb-1">
														Employees
													</p>
													<h5 class="text-lg font-semibold text-primary mb-0">96</h5>
												</div>
											</div>
										</div>
									</div></div><div class="owl-item cloned active" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lightwarning dark:bg-darkwarning w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-briefcase.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-warning mb-1">
														Clients
													</p>
													<h5 class="text-lg font-semibold text-warning mb-0">3,650</h5>
												</div>
											</div>
										</div>
									</div></div><div class="owl-item cloned active" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lightinfo dark:bg-darkinfo w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-mailbox.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-info mb-1">
														Projects
													</p>
													<h5 class="text-lg font-semibold text-info mb-0">356</h5>
												</div>
											</div>
										</div>
									</div></div><div class="owl-item cloned active" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lighterror dark:bg-darkerror w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-favorites.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-error mb-1">
														Events
													</p>
													<h5 class="text-lg font-semibold text-error mb-0">696</h5>
												</div>
											</div>
										</div>
									</div></div><div class="owl-item cloned active" style="width: 187.2px; margin-right: 24px;"><div class="item">
										<div class="card mb-0 shadow-none bg-lightsuccess dark:bg-darksuccess w-full">
											<div class="card-body">
												<div class="text-center">
													<div class="flex justify-center">
														<img src="./assets/images/svgs/icon-speech-bubble.svg" width="50" height="50" class="mb-3" alt="image">
													</div>
													<p class="font-semibold  text-success mb-1">
														Payroll
													</p>
													<h5 class="text-lg font-semibold text-success mb-0">$96k</h5>
												</div>
											</div>
										</div>
									</div></div></div></div><div class="owl-nav disabled"><button type="button" role="presentation" class="owl-prev"><span aria-label="Previous">‹</span></button><button type="button" role="presentation" class="owl-next"><span aria-label="Next">›</span></button></div><div class="owl-dots disabled"></div></div>
							</div>
							<!---Top Cards End--->

							<!---Revenu Update / Yearly Breakups Cards--->
							<div class="lg:col-span-8 md:col-span-12 sm:col-span-12 col-span-12">
								<div class="card ">
									<div class="card-body">
										<div class="sm:flex items-center justify-between mb-6">
											<div>
												<h5 class="card-title">Revenue Updates</h5>
												<p class="card-subtitle">Overview of Profit</p>
											</div>
											<div class="sm:mt-0 mt-4">
												<select>
													<option selected="">Year 2025</option>
													<option>Year 2024</option>
													<option>Year 2023</option>
												</select>
											</div>
										</div>
										<div class="-me-6">
											<div id="revenue-updates" style="min-height: 343px;" class=""><div id="apexchartsjo3nmv1m" class="apexcharts-canvas apexchartsjo3nmv1m apexcharts-theme-light" style="width: 644px; height: 328px;"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)" width="644" height="328"><foreignObject x="0" y="0" width="644" height="328"><style type="text/css">
      .apexcharts-flip-y {
        transform: scaleY(-1) translateY(-100%);
        transform-origin: top;
        transform-box: fill-box;
      }
      .apexcharts-flip-x {
        transform: scaleX(-1);
        transform-origin: center;
        transform-box: fill-box;
      }
      .apexcharts-legend {
        display: flex;
        overflow: auto;
        padding: 0 10px;
      }
      .apexcharts-legend.apexcharts-legend-group-horizontal {
        flex-direction: column;
      }
      .apexcharts-legend-group {
        display: flex;
      }
      .apexcharts-legend-group-vertical {
        flex-direction: column-reverse;
      }
      .apexcharts-legend.apx-legend-position-bottom, .apexcharts-legend.apx-legend-position-top {
        flex-wrap: wrap
      }
      .apexcharts-legend.apx-legend-position-right, .apexcharts-legend.apx-legend-position-left {
        flex-direction: column;
        bottom: 0;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-left, .apexcharts-legend.apx-legend-position-top.apexcharts-align-left, .apexcharts-legend.apx-legend-position-right, .apexcharts-legend.apx-legend-position-left {
        justify-content: flex-start;
        align-items: flex-start;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-center, .apexcharts-legend.apx-legend-position-top.apexcharts-align-center {
        justify-content: center;
        align-items: center;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-right, .apexcharts-legend.apx-legend-position-top.apexcharts-align-right {
        justify-content: flex-end;
        align-items: flex-end;
      }
      .apexcharts-legend-series {
        cursor: pointer;
        line-height: normal;
        display: flex;
        align-items: center;
      }
      .apexcharts-legend-text {
        position: relative;
        font-size: 14px;
      }
      .apexcharts-legend-text *, .apexcharts-legend-marker * {
        pointer-events: none;
      }
      .apexcharts-legend-marker {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        margin-right: 1px;
      }

      .apexcharts-legend-series.apexcharts-no-click {
        cursor: auto;
      }
      .apexcharts-legend .apexcharts-hidden-zero-series, .apexcharts-legend .apexcharts-hidden-null-series {
        display: none !important;
      }
      .apexcharts-inactive-legend {
        opacity: 0.45;
      }

    </style></foreignObject><g class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g class="apexcharts-yaxis" rel="0" transform="translate(12.558975219726562, 0)"><g class="apexcharts-yaxis-texts-g"><text x="20" y="33.666666666666664" text-anchor="end" dominant-baseline="auto" font-size="11px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-yaxis-label " style="font-family: inherit;"><tspan>3k</tspan><title>3k</title></text><text x="20" y="76.51866666666666" text-anchor="end" dominant-baseline="auto" font-size="11px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-yaxis-label " style="font-family: inherit;"><tspan>2k</tspan><title>2k</title></text><text x="20" y="119.37066666666666" text-anchor="end" dominant-baseline="auto" font-size="11px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-yaxis-label " style="font-family: inherit;"><tspan>1k</tspan><title>1k</title></text><text x="20" y="162.22266666666667" text-anchor="end" dominant-baseline="auto" font-size="11px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-yaxis-label " style="font-family: inherit;"><tspan>0k</tspan><title>0k</title></text><text x="20" y="205.07466666666667" text-anchor="end" dominant-baseline="auto" font-size="11px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-yaxis-label " style="font-family: inherit;"><tspan>-1k</tspan><title>-1k</title></text><text x="20" y="247.92666666666668" text-anchor="end" dominant-baseline="auto" font-size="11px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-yaxis-label " style="font-family: inherit;"><tspan>-2k</tspan><title>-2k</title></text><text x="20" y="290.77866666666665" text-anchor="end" dominant-baseline="auto" font-size="11px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-yaxis-label " style="font-family: inherit;"><tspan>-3k</tspan><title>-3k</title></text></g></g><g class="apexcharts-inner apexcharts-graphical" transform="translate(42.55897521972656, 30)"><defs><linearGradient x1="0" y1="0" x2="0" y2="1" id="SvgjsLinearGradient1004"><stop stop-opacity="0.4" stop-color="rgba(216,227,240,0.4)" offset="0"></stop><stop stop-opacity="0.5" stop-color="rgba(190,209,230,0.5)" offset="1"></stop><stop stop-opacity="0.5" stop-color="rgba(190,209,230,0.5)" offset="1"></stop></linearGradient><clipPath id="gridRectMaskjo3nmv1m"><rect width="583.4710388183594" height="261.11199999999997" x="-2" y="-2" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectBarMaskjo3nmv1m"><rect width="583.4710388183594" height="261.11199999999997" x="-2" y="-2" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectMarkerMaskjo3nmv1m"><rect width="579.4710388183594" height="257.11199999999997" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="forecastMaskjo3nmv1m"></clipPath><clipPath id="nonForecastMaskjo3nmv1m"></clipPath><filter id="SvgjsFilter1007" filterUnits="userSpaceOnUse" width="200%" height="200%" x="-50%" y="-50%"><feColorMatrix id="SvgjsFeColorMatrix1006" result="brightness" in="SourceGraphic" type="matrix" values="
          2 0 0 0 0
          0 2 0 0 0
          0 0 2 0 0
          0 0 0 1 0
        "></feColorMatrix></filter><filter id="SvgjsFilter1009" filterUnits="userSpaceOnUse" width="200%" height="200%" x="-50%" y="-50%"><feColorMatrix id="SvgjsFeColorMatrix1008" result="brightness" in="SourceGraphic" type="matrix" values="
          2 0 0 0 0
          0 2 0 0 0
          0 0 2 0 0
          0 0 0 1 0
        "></feColorMatrix></filter></defs><rect width="9.657850646972657" height="257.11199999999997" x="549.7107398986816" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="#b6b6b6" stroke-dasharray="3" fill="url(#SvgjsLinearGradient1004)" class="apexcharts-xcrosshairs" y2="257.11199999999997" filter="none" fill-opacity="0.9" x1="549.7107398986816" x2="549.7107398986816"></rect><line x1="0" y1="257.11199999999997" x2="0" y2="263.11199999999997" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line x1="48.28925323486328" y1="257.11199999999997" x2="48.28925323486328" y2="263.11199999999997" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line x1="96.57850646972656" y1="257.11199999999997" x2="96.57850646972656" y2="263.11199999999997" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line x1="144.86775970458984" y1="257.11199999999997" x2="144.86775970458984" y2="263.11199999999997" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line x1="193.15701293945312" y1="257.11199999999997" x2="193.15701293945312" y2="263.11199999999997" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line x1="241.4462661743164" y1="257.11199999999997" x2="241.4462661743164" y2="263.11199999999997" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line x1="289.7355194091797" y1="257.11199999999997" x2="289.7355194091797" y2="263.11199999999997" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line x1="338.02477264404297" y1="257.11199999999997" x2="338.02477264404297" y2="263.11199999999997" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line x1="386.31402587890625" y1="257.11199999999997" x2="386.31402587890625" y2="263.11199999999997" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line x1="434.60327911376953" y1="257.11199999999997" x2="434.60327911376953" y2="263.11199999999997" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line x1="482.8925323486328" y1="257.11199999999997" x2="482.8925323486328" y2="263.11199999999997" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line x1="531.1817855834961" y1="257.11199999999997" x2="531.1817855834961" y2="263.11199999999997" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line x1="579.4710388183594" y1="257.11199999999997" x2="579.4710388183594" y2="263.11199999999997" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><g class="apexcharts-grid"><g class="apexcharts-gridlines-horizontal"><line x1="0" y1="42.852" x2="579.4710388183594" y2="42.852" stroke="rgba(0,0,0,0.1)" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-gridline"></line><line x1="0" y1="85.704" x2="579.4710388183594" y2="85.704" stroke="rgba(0,0,0,0.1)" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-gridline"></line><line x1="0" y1="128.55599999999998" x2="579.4710388183594" y2="128.55599999999998" stroke="rgba(0,0,0,0.1)" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-gridline"></line><line x1="0" y1="171.408" x2="579.4710388183594" y2="171.408" stroke="rgba(0,0,0,0.1)" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-gridline"></line><line x1="0" y1="214.26" x2="579.4710388183594" y2="214.26" stroke="rgba(0,0,0,0.1)" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-gridline"></line></g><g class="apexcharts-gridlines-vertical"></g><line x1="0" y1="257.11199999999997" x2="579.4710388183594" y2="257.11199999999997" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line><line x1="0" y1="1" x2="0" y2="257.11199999999997" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line></g><g class="apexcharts-grid-borders"><line x1="0" y1="0" x2="579.4710388183594" y2="0" stroke="rgba(0,0,0,0.1)" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-gridline"></line><line x1="0" y1="257.11199999999997" x2="579.4710388183594" y2="257.11199999999997" stroke="rgba(0,0,0,0.1)" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-gridline"></line></g><g class="apexcharts-bar-series apexcharts-plot-series"><g class="apexcharts-series" seriesName="Eaningsxthisxmonth" rel="1" data:realIndex="0"><path d="M 19.315701293945313 128.557 L 19.315701293945313 70.279 C 19.315701293945313 67.279 22.315701293945313 64.279 25.315701293945313 64.279 L 25.315701293945313 64.279 C 27.14462661743164 64.279 28.97355194091797 67.279 28.97355194091797 70.279 L 28.97355194091797 128.557 z " fill="var(--color-primary)" fill-opacity="1" stroke="var(--color-primary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="0" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 19.315701293945313 128.557 L 19.315701293945313 70.279 C 19.315701293945313 67.279 22.315701293945313 64.279 25.315701293945313 64.279 L 25.315701293945313 64.279 C 27.14462661743164 64.279 28.97355194091797 67.279 28.97355194091797 70.279 L 28.97355194091797 128.557 z " pathFrom="M 19.315701293945313 128.557 L 19.315701293945313 128.557 L 28.97355194091797 128.557 L 28.97355194091797 128.557 L 28.97355194091797 128.557 L 28.97355194091797 128.557 L 28.97355194091797 128.557 L 19.315701293945313 128.557 z" cy="64.27799999999999" cx="67.60495452880859" j="0" val="1500" barHeight="64.27799999999999" barWidth="9.657850646972657"></path><path d="M 67.60495452880859 128.557 L 67.60495452880859 18.856600000000007 C 67.60495452880859 15.856600000000007 70.60495452880859 12.85660000000001 73.60495452880859 12.85660000000001 L 73.60495452880859 12.85660000000001 C 75.43387985229492 12.85660000000001 77.26280517578125 15.856600000000007 77.26280517578125 18.856600000000007 L 77.26280517578125 128.557 z " fill="var(--color-primary)" fill-opacity="1" stroke="var(--color-primary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="0" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 67.60495452880859 128.557 L 67.60495452880859 18.856600000000007 C 67.60495452880859 15.856600000000007 70.60495452880859 12.85660000000001 73.60495452880859 12.85660000000001 L 73.60495452880859 12.85660000000001 C 75.43387985229492 12.85660000000001 77.26280517578125 15.856600000000007 77.26280517578125 18.856600000000007 L 77.26280517578125 128.557 z " pathFrom="M 67.60495452880859 128.557 L 67.60495452880859 128.557 L 77.26280517578125 128.557 L 77.26280517578125 128.557 L 77.26280517578125 128.557 L 77.26280517578125 128.557 L 77.26280517578125 128.557 L 67.60495452880859 128.557 z" cy="12.85560000000001" cx="115.89420776367187" j="1" val="2700" barHeight="115.70039999999997" barWidth="9.657850646972657"></path><path d="M 115.89420776367187 128.557 L 115.89420776367187 40.282599999999995 C 115.89420776367187 37.282599999999995 118.89420776367187 34.282599999999995 121.89420776367187 34.282599999999995 L 121.89420776367187 34.282599999999995 C 123.7231330871582 34.282599999999995 125.55205841064453 37.282599999999995 125.55205841064453 40.282599999999995 L 125.55205841064453 128.557 z " fill="var(--color-primary)" fill-opacity="1" stroke="var(--color-primary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="0" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 115.89420776367187 128.557 L 115.89420776367187 40.282599999999995 C 115.89420776367187 37.282599999999995 118.89420776367187 34.282599999999995 121.89420776367187 34.282599999999995 L 121.89420776367187 34.282599999999995 C 123.7231330871582 34.282599999999995 125.55205841064453 37.282599999999995 125.55205841064453 40.282599999999995 L 125.55205841064453 128.557 z " pathFrom="M 115.89420776367187 128.557 L 115.89420776367187 128.557 L 125.55205841064453 128.557 L 125.55205841064453 128.557 L 125.55205841064453 128.557 L 125.55205841064453 128.557 L 125.55205841064453 128.557 L 115.89420776367187 128.557 z" cy="34.2816" cx="164.18346099853517" j="2" val="2200" barHeight="94.27439999999999" barWidth="9.657850646972657"></path><path d="M 164.18346099853517 128.557 L 164.18346099853517 6.001 C 164.18346099853517 3.0010000000000003 167.18346099853517 0.001 170.18346099853517 0.001 L 170.18346099853517 0.001 C 172.01238632202148 0.001 173.84131164550783 3.001 173.84131164550783 6.001 L 173.84131164550783 128.557 z " fill="var(--color-primary)" fill-opacity="1" stroke="var(--color-primary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="0" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 164.18346099853517 128.557 L 164.18346099853517 6.001 C 164.18346099853517 3.0010000000000003 167.18346099853517 0.001 170.18346099853517 0.001 L 170.18346099853517 0.001 C 172.01238632202148 0.001 173.84131164550783 3.001 173.84131164550783 6.001 L 173.84131164550783 128.557 z " pathFrom="M 164.18346099853517 128.557 L 164.18346099853517 128.557 L 173.84131164550783 128.557 L 173.84131164550783 128.557 L 173.84131164550783 128.557 L 173.84131164550783 128.557 L 173.84131164550783 128.557 L 164.18346099853517 128.557 z" cy="0" cx="212.47271423339845" j="3" val="3000" barHeight="128.55599999999998" barWidth="9.657850646972657"></path><path d="M 212.47271423339845 128.557 L 212.47271423339845 70.279 C 212.47271423339845 67.279 215.47271423339845 64.279 218.47271423339845 64.279 L 218.47271423339845 64.279 C 220.30163955688477 64.279 222.1305648803711 67.279 222.1305648803711 70.279 L 222.1305648803711 128.557 z " fill="var(--color-primary)" fill-opacity="1" stroke="var(--color-primary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="0" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 212.47271423339845 128.557 L 212.47271423339845 70.279 C 212.47271423339845 67.279 215.47271423339845 64.279 218.47271423339845 64.279 L 218.47271423339845 64.279 C 220.30163955688477 64.279 222.1305648803711 67.279 222.1305648803711 70.279 L 222.1305648803711 128.557 z " pathFrom="M 212.47271423339845 128.557 L 212.47271423339845 128.557 L 222.1305648803711 128.557 L 222.1305648803711 128.557 L 222.1305648803711 128.557 L 222.1305648803711 128.557 L 222.1305648803711 128.557 L 212.47271423339845 128.557 z" cy="64.27799999999999" cx="260.76196746826173" j="4" val="1500" barHeight="64.27799999999999" barWidth="9.657850646972657"></path><path d="M 260.76196746826173 128.557 L 260.76196746826173 91.705 C 260.76196746826173 88.705 263.76196746826173 85.705 266.76196746826173 85.705 L 266.76196746826173 85.705 C 268.59089279174805 85.705 270.41981811523436 88.705 270.41981811523436 91.705 L 270.41981811523436 128.557 z " fill="var(--color-primary)" fill-opacity="1" stroke="var(--color-primary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="0" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 260.76196746826173 128.557 L 260.76196746826173 91.705 C 260.76196746826173 88.705 263.76196746826173 85.705 266.76196746826173 85.705 L 266.76196746826173 85.705 C 268.59089279174805 85.705 270.41981811523436 88.705 270.41981811523436 91.705 L 270.41981811523436 128.557 z " pathFrom="M 260.76196746826173 128.557 L 260.76196746826173 128.557 L 270.41981811523436 128.557 L 270.41981811523436 128.557 L 270.41981811523436 128.557 L 270.41981811523436 128.557 L 270.41981811523436 128.557 L 260.76196746826173 128.557 z" cy="85.704" cx="309.051220703125" j="5" val="1000" barHeight="42.85199999999999" barWidth="9.657850646972657"></path><path d="M 309.051220703125 128.557 L 309.051220703125 74.5642 C 309.051220703125 71.5642 312.051220703125 68.5642 315.051220703125 68.5642 L 315.051220703125 68.5642 C 316.8801460266113 68.5642 318.70907135009764 71.5642 318.70907135009764 74.5642 L 318.70907135009764 128.557 z " fill="var(--color-primary)" fill-opacity="1" stroke="var(--color-primary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="0" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 309.051220703125 128.557 L 309.051220703125 74.5642 C 309.051220703125 71.5642 312.051220703125 68.5642 315.051220703125 68.5642 L 315.051220703125 68.5642 C 316.8801460266113 68.5642 318.70907135009764 71.5642 318.70907135009764 74.5642 L 318.70907135009764 128.557 z " pathFrom="M 309.051220703125 128.557 L 309.051220703125 128.557 L 318.70907135009764 128.557 L 318.70907135009764 128.557 L 318.70907135009764 128.557 L 318.70907135009764 128.557 L 318.70907135009764 128.557 L 309.051220703125 128.557 z" cy="68.5632" cx="357.3404739379883" j="6" val="1400" barHeight="59.99279999999999" barWidth="9.657850646972657"></path><path d="M 357.3404739379883 128.557 L 357.3404739379883 31.712200000000006 C 357.3404739379883 28.712200000000006 360.3404739379883 25.712200000000006 363.3404739379883 25.712200000000006 L 363.3404739379883 25.712200000000006 C 365.1693992614746 25.712200000000006 366.9983245849609 28.712200000000006 366.9983245849609 31.712200000000006 L 366.9983245849609 128.557 z " fill="var(--color-primary)" fill-opacity="1" stroke="var(--color-primary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="0" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 357.3404739379883 128.557 L 357.3404739379883 31.712200000000006 C 357.3404739379883 28.712200000000006 360.3404739379883 25.712200000000006 363.3404739379883 25.712200000000006 L 363.3404739379883 25.712200000000006 C 365.1693992614746 25.712200000000006 366.9983245849609 28.712200000000006 366.9983245849609 31.712200000000006 L 366.9983245849609 128.557 z " pathFrom="M 357.3404739379883 128.557 L 357.3404739379883 128.557 L 366.9983245849609 128.557 L 366.9983245849609 128.557 L 366.9983245849609 128.557 L 366.9983245849609 128.557 L 366.9983245849609 128.557 L 357.3404739379883 128.557 z" cy="25.711200000000005" cx="405.6297271728516" j="7" val="2400" barHeight="102.84479999999998" barWidth="9.657850646972657"></path><path d="M 405.6297271728516 128.557 L 405.6297271728516 53.13819999999999 C 405.6297271728516 50.13819999999999 408.6297271728516 47.13819999999999 411.6297271728516 47.13819999999999 L 411.6297271728516 47.13819999999999 C 413.4586524963379 47.13819999999999 415.2875778198242 50.13819999999999 415.2875778198242 53.13819999999999 L 415.2875778198242 128.557 z " fill="var(--color-primary)" fill-opacity="1" stroke="var(--color-primary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="0" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 405.6297271728516 128.557 L 405.6297271728516 53.13819999999999 C 405.6297271728516 50.13819999999999 408.6297271728516 47.13819999999999 411.6297271728516 47.13819999999999 L 411.6297271728516 47.13819999999999 C 413.4586524963379 47.13819999999999 415.2875778198242 50.13819999999999 415.2875778198242 53.13819999999999 L 415.2875778198242 128.557 z " pathFrom="M 405.6297271728516 128.557 L 405.6297271728516 128.557 L 415.2875778198242 128.557 L 415.2875778198242 128.557 L 415.2875778198242 128.557 L 415.2875778198242 128.557 L 415.2875778198242 128.557 L 405.6297271728516 128.557 z" cy="47.13719999999999" cx="453.91898040771486" j="8" val="1900" barHeight="81.41879999999999" barWidth="9.657850646972657"></path><path d="M 453.91898040771486 128.557 L 453.91898040771486 35.99740000000001 C 453.91898040771486 32.99740000000001 456.91898040771486 29.99740000000001 459.91898040771486 29.99740000000001 L 459.91898040771486 29.99740000000001 C 461.7479057312012 29.99740000000001 463.5768310546875 32.99740000000001 463.5768310546875 35.99740000000001 L 463.5768310546875 128.557 z " fill="var(--color-primary)" fill-opacity="1" stroke="var(--color-primary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="0" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 453.91898040771486 128.557 L 453.91898040771486 35.99740000000001 C 453.91898040771486 32.99740000000001 456.91898040771486 29.99740000000001 459.91898040771486 29.99740000000001 L 459.91898040771486 29.99740000000001 C 461.7479057312012 29.99740000000001 463.5768310546875 32.99740000000001 463.5768310546875 35.99740000000001 L 463.5768310546875 128.557 z " pathFrom="M 453.91898040771486 128.557 L 453.91898040771486 128.557 L 463.5768310546875 128.557 L 463.5768310546875 128.557 L 463.5768310546875 128.557 L 463.5768310546875 128.557 L 463.5768310546875 128.557 L 453.91898040771486 128.557 z" cy="29.99640000000001" cx="502.20823364257814" j="9" val="2300" barHeight="98.55959999999997" barWidth="9.657850646972657"></path><path d="M 502.20823364257814 128.557 L 502.20823364257814 74.5642 C 502.20823364257814 71.5642 505.20823364257814 68.5642 508.20823364257814 68.5642 L 508.20823364257814 68.5642 C 510.03715896606445 68.5642 511.86608428955077 71.5642 511.86608428955077 74.5642 L 511.86608428955077 128.557 z " fill="var(--color-primary)" fill-opacity="1" stroke="var(--color-primary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="0" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 502.20823364257814 128.557 L 502.20823364257814 74.5642 C 502.20823364257814 71.5642 505.20823364257814 68.5642 508.20823364257814 68.5642 L 508.20823364257814 68.5642 C 510.03715896606445 68.5642 511.86608428955077 71.5642 511.86608428955077 74.5642 L 511.86608428955077 128.557 z " pathFrom="M 502.20823364257814 128.557 L 502.20823364257814 128.557 L 511.86608428955077 128.557 L 511.86608428955077 128.557 L 511.86608428955077 128.557 L 511.86608428955077 128.557 L 511.86608428955077 128.557 L 502.20823364257814 128.557 z" cy="68.5632" cx="550.4974868774414" j="10" val="1400" barHeight="59.99279999999999" barWidth="9.657850646972657"></path><path d="M 550.4974868774414 128.557 L 550.4974868774414 87.4198 C 550.4974868774414 84.4198 553.4974868774414 81.4198 556.4974868774414 81.4198 L 556.4974868774414 81.4198 C 558.3264122009277 81.4198 560.155337524414 84.4198 560.155337524414 87.4198 L 560.155337524414 128.557 z " fill="var(--color-primary)" fill-opacity="1" stroke="var(--color-primary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="0" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 550.4974868774414 128.557 L 550.4974868774414 87.4198 C 550.4974868774414 84.4198 553.4974868774414 81.4198 556.4974868774414 81.4198 L 556.4974868774414 81.4198 C 558.3264122009277 81.4198 560.155337524414 84.4198 560.155337524414 87.4198 L 560.155337524414 128.557 z " pathFrom="M 550.4974868774414 128.557 L 550.4974868774414 128.557 L 560.155337524414 128.557 L 560.155337524414 128.557 L 560.155337524414 128.557 L 560.155337524414 128.557 L 560.155337524414 128.557 L 550.4974868774414 128.557 z" cy="81.41879999999999" cx="598.7867401123046" j="11" val="1100" barHeight="47.13719999999999" barWidth="9.657850646972657"></path><g class="apexcharts-bar-goals-markers"><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g></g></g><g class="apexcharts-series" seriesName="Expensexthisxmonth" rel="2" data:realIndex="1"><path d="M 19.315701293945313 128.558 L 19.315701293945313 199.69159999999997 C 19.315701293945313 202.69159999999997 22.315701293945313 205.69159999999997 25.315701293945313 205.69159999999997 L 25.315701293945313 205.69159999999997 C 27.14462661743164 205.69159999999997 28.97355194091797 202.69159999999997 28.97355194091797 199.69159999999997 L 28.97355194091797 128.558 z " fill="var(--color-secondary)" fill-opacity="1" stroke="var(--color-secondary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="1" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 19.315701293945313 128.558 L 19.315701293945313 199.69159999999997 C 19.315701293945313 202.69159999999997 22.315701293945313 205.69159999999997 25.315701293945313 205.69159999999997 L 25.315701293945313 205.69159999999997 C 27.14462661743164 205.69159999999997 28.97355194091797 202.69159999999997 28.97355194091797 199.69159999999997 L 28.97355194091797 128.558 z " pathFrom="M 19.315701293945313 128.558 L 19.315701293945313 128.558 L 28.97355194091797 128.558 L 28.97355194091797 128.558 L 28.97355194091797 128.558 L 28.97355194091797 128.558 L 28.97355194091797 128.558 L 19.315701293945313 128.558 z" cy="205.69059999999996" cx="67.60495452880859" j="0" val="-1800" barHeight="-77.13359999999999" barWidth="9.657850646972657"></path><path d="M 67.60495452880859 128.558 L 67.60495452880859 169.69519999999997 C 67.60495452880859 172.69519999999997 70.60495452880859 175.69519999999997 73.60495452880859 175.69519999999997 L 73.60495452880859 175.69519999999997 C 75.43387985229492 175.69519999999997 77.26280517578125 172.69519999999997 77.26280517578125 169.69519999999997 L 77.26280517578125 128.558 z " fill="var(--color-secondary)" fill-opacity="1" stroke="var(--color-secondary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="1" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 67.60495452880859 128.558 L 67.60495452880859 169.69519999999997 C 67.60495452880859 172.69519999999997 70.60495452880859 175.69519999999997 73.60495452880859 175.69519999999997 L 73.60495452880859 175.69519999999997 C 75.43387985229492 175.69519999999997 77.26280517578125 172.69519999999997 77.26280517578125 169.69519999999997 L 77.26280517578125 128.558 z " pathFrom="M 67.60495452880859 128.558 L 67.60495452880859 128.558 L 77.26280517578125 128.558 L 77.26280517578125 128.558 L 77.26280517578125 128.558 L 77.26280517578125 128.558 L 77.26280517578125 128.558 L 67.60495452880859 128.558 z" cy="175.69419999999997" cx="115.89420776367187" j="1" val="-1100" barHeight="-47.13719999999999" barWidth="9.657850646972657"></path><path d="M 115.89420776367187 128.558 L 115.89420776367187 229.68799999999996 C 115.89420776367187 232.68799999999996 118.89420776367187 235.68799999999996 121.89420776367187 235.68799999999996 L 121.89420776367187 235.68799999999996 C 123.7231330871582 235.68799999999996 125.55205841064453 232.68799999999996 125.55205841064453 229.68799999999996 L 125.55205841064453 128.558 z " fill="var(--color-secondary)" fill-opacity="1" stroke="var(--color-secondary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="1" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 115.89420776367187 128.558 L 115.89420776367187 229.68799999999996 C 115.89420776367187 232.68799999999996 118.89420776367187 235.68799999999996 121.89420776367187 235.68799999999996 L 121.89420776367187 235.68799999999996 C 123.7231330871582 235.68799999999996 125.55205841064453 232.68799999999996 125.55205841064453 229.68799999999996 L 125.55205841064453 128.558 z " pathFrom="M 115.89420776367187 128.558 L 115.89420776367187 128.558 L 125.55205841064453 128.558 L 125.55205841064453 128.558 L 125.55205841064453 128.558 L 125.55205841064453 128.558 L 125.55205841064453 128.558 L 115.89420776367187 128.558 z" cy="235.68699999999995" cx="164.18346099853517" j="2" val="-2500" barHeight="-107.12999999999998" barWidth="9.657850646972657"></path><path d="M 164.18346099853517 128.558 L 164.18346099853517 186.83599999999998 C 164.18346099853517 189.83599999999998 167.18346099853517 192.83599999999998 170.18346099853517 192.83599999999998 L 170.18346099853517 192.83599999999998 C 172.01238632202148 192.83599999999998 173.84131164550783 189.83599999999998 173.84131164550783 186.83599999999998 L 173.84131164550783 128.558 z " fill="var(--color-secondary)" fill-opacity="1" stroke="var(--color-secondary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="1" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 164.18346099853517 128.558 L 164.18346099853517 186.83599999999998 C 164.18346099853517 189.83599999999998 167.18346099853517 192.83599999999998 170.18346099853517 192.83599999999998 L 170.18346099853517 192.83599999999998 C 172.01238632202148 192.83599999999998 173.84131164550783 189.83599999999998 173.84131164550783 186.83599999999998 L 173.84131164550783 128.558 z " pathFrom="M 164.18346099853517 128.558 L 164.18346099853517 128.558 L 173.84131164550783 128.558 L 173.84131164550783 128.558 L 173.84131164550783 128.558 L 173.84131164550783 128.558 L 173.84131164550783 128.558 L 164.18346099853517 128.558 z" cy="192.83499999999998" cx="212.47271423339845" j="3" val="-1500" barHeight="-64.27799999999999" barWidth="9.657850646972657"></path><path d="M 212.47271423339845 128.558 L 212.47271423339845 148.26919999999998 C 212.47271423339845 151.26919999999998 215.47271423339845 154.26919999999998 218.47271423339845 154.26919999999998 L 218.47271423339845 154.26919999999998 C 220.30163955688477 154.26919999999998 222.1305648803711 151.26919999999998 222.1305648803711 148.26919999999998 L 222.1305648803711 128.558 z " fill="var(--color-secondary)" fill-opacity="1" stroke="var(--color-secondary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="1" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 212.47271423339845 128.558 L 212.47271423339845 148.26919999999998 C 212.47271423339845 151.26919999999998 215.47271423339845 154.26919999999998 218.47271423339845 154.26919999999998 L 218.47271423339845 154.26919999999998 C 220.30163955688477 154.26919999999998 222.1305648803711 151.26919999999998 222.1305648803711 148.26919999999998 L 222.1305648803711 128.558 z " pathFrom="M 212.47271423339845 128.558 L 212.47271423339845 128.558 L 222.1305648803711 128.558 L 222.1305648803711 128.558 L 222.1305648803711 128.558 L 222.1305648803711 128.558 L 222.1305648803711 128.558 L 212.47271423339845 128.558 z" cy="154.26819999999998" cx="260.76196746826173" j="4" val="-600" barHeight="-25.711199999999995" barWidth="9.657850646972657"></path><path d="M 260.76196746826173 128.558 L 260.76196746826173 199.69159999999997 C 260.76196746826173 202.69159999999997 263.76196746826173 205.69159999999997 266.76196746826173 205.69159999999997 L 266.76196746826173 205.69159999999997 C 268.59089279174805 205.69159999999997 270.41981811523436 202.69159999999997 270.41981811523436 199.69159999999997 L 270.41981811523436 128.558 z " fill="var(--color-secondary)" fill-opacity="1" stroke="var(--color-secondary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="1" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 260.76196746826173 128.558 L 260.76196746826173 199.69159999999997 C 260.76196746826173 202.69159999999997 263.76196746826173 205.69159999999997 266.76196746826173 205.69159999999997 L 266.76196746826173 205.69159999999997 C 268.59089279174805 205.69159999999997 270.41981811523436 202.69159999999997 270.41981811523436 199.69159999999997 L 270.41981811523436 128.558 z " pathFrom="M 260.76196746826173 128.558 L 260.76196746826173 128.558 L 270.41981811523436 128.558 L 270.41981811523436 128.558 L 270.41981811523436 128.558 L 270.41981811523436 128.558 L 270.41981811523436 128.558 L 260.76196746826173 128.558 z" cy="205.69059999999996" cx="309.051220703125" j="5" val="-1800" barHeight="-77.13359999999999" barWidth="9.657850646972657"></path><path d="M 309.051220703125 128.558 L 309.051220703125 173.98039999999997 C 309.051220703125 176.98039999999997 312.051220703125 179.98039999999997 315.051220703125 179.98039999999997 L 315.051220703125 179.98039999999997 C 316.8801460266113 179.98039999999997 318.70907135009764 176.98039999999997 318.70907135009764 173.98039999999997 L 318.70907135009764 128.558 z " fill="var(--color-secondary)" fill-opacity="1" stroke="var(--color-secondary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="1" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 309.051220703125 128.558 L 309.051220703125 173.98039999999997 C 309.051220703125 176.98039999999997 312.051220703125 179.98039999999997 315.051220703125 179.98039999999997 L 315.051220703125 179.98039999999997 C 316.8801460266113 179.98039999999997 318.70907135009764 176.98039999999997 318.70907135009764 173.98039999999997 L 318.70907135009764 128.558 z " pathFrom="M 309.051220703125 128.558 L 309.051220703125 128.558 L 318.70907135009764 128.558 L 318.70907135009764 128.558 L 318.70907135009764 128.558 L 318.70907135009764 128.558 L 318.70907135009764 128.558 L 309.051220703125 128.558 z" cy="179.97939999999997" cx="357.3404739379883" j="6" val="-1200" barHeight="-51.42239999999999" barWidth="9.657850646972657"></path><path d="M 357.3404739379883 128.558 L 357.3404739379883 221.11759999999995 C 357.3404739379883 224.11759999999995 360.3404739379883 227.11759999999995 363.3404739379883 227.11759999999995 L 363.3404739379883 227.11759999999995 C 365.1693992614746 227.11759999999995 366.9983245849609 224.11759999999995 366.9983245849609 221.11759999999995 L 366.9983245849609 128.558 z " fill="var(--color-secondary)" fill-opacity="1" stroke="var(--color-secondary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="1" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 357.3404739379883 128.558 L 357.3404739379883 221.11759999999995 C 357.3404739379883 224.11759999999995 360.3404739379883 227.11759999999995 363.3404739379883 227.11759999999995 L 363.3404739379883 227.11759999999995 C 365.1693992614746 227.11759999999995 366.9983245849609 224.11759999999995 366.9983245849609 221.11759999999995 L 366.9983245849609 128.558 z " pathFrom="M 357.3404739379883 128.558 L 357.3404739379883 128.558 L 366.9983245849609 128.558 L 366.9983245849609 128.558 L 366.9983245849609 128.558 L 366.9983245849609 128.558 L 366.9983245849609 128.558 L 357.3404739379883 128.558 z" cy="227.11659999999995" cx="405.6297271728516" j="7" val="-2300" barHeight="-98.55959999999997" barWidth="9.657850646972657"></path><path d="M 405.6297271728516 128.558 L 405.6297271728516 203.9768 C 405.6297271728516 206.9768 408.6297271728516 209.9768 411.6297271728516 209.9768 L 411.6297271728516 209.9768 C 413.4586524963379 209.9768 415.2875778198242 206.9768 415.2875778198242 203.9768 L 415.2875778198242 128.558 z " fill="var(--color-secondary)" fill-opacity="1" stroke="var(--color-secondary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="1" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 405.6297271728516 128.558 L 405.6297271728516 203.9768 C 405.6297271728516 206.9768 408.6297271728516 209.9768 411.6297271728516 209.9768 L 411.6297271728516 209.9768 C 413.4586524963379 209.9768 415.2875778198242 206.9768 415.2875778198242 203.9768 L 415.2875778198242 128.558 z " pathFrom="M 405.6297271728516 128.558 L 405.6297271728516 128.558 L 415.2875778198242 128.558 L 415.2875778198242 128.558 L 415.2875778198242 128.558 L 415.2875778198242 128.558 L 415.2875778198242 128.558 L 405.6297271728516 128.558 z" cy="209.9758" cx="453.91898040771486" j="8" val="-1900" barHeight="-81.41879999999999" barWidth="9.657850646972657"></path><path d="M 453.91898040771486 128.558 L 453.91898040771486 221.11759999999995 C 453.91898040771486 224.11759999999995 456.91898040771486 227.11759999999995 459.91898040771486 227.11759999999995 L 459.91898040771486 227.11759999999995 C 461.7479057312012 227.11759999999995 463.5768310546875 224.11759999999995 463.5768310546875 221.11759999999995 L 463.5768310546875 128.558 z " fill="var(--color-secondary)" fill-opacity="1" stroke="var(--color-secondary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="1" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 453.91898040771486 128.558 L 453.91898040771486 221.11759999999995 C 453.91898040771486 224.11759999999995 456.91898040771486 227.11759999999995 459.91898040771486 227.11759999999995 L 459.91898040771486 227.11759999999995 C 461.7479057312012 227.11759999999995 463.5768310546875 224.11759999999995 463.5768310546875 221.11759999999995 L 463.5768310546875 128.558 z " pathFrom="M 453.91898040771486 128.558 L 453.91898040771486 128.558 L 463.5768310546875 128.558 L 463.5768310546875 128.558 L 463.5768310546875 128.558 L 463.5768310546875 128.558 L 463.5768310546875 128.558 L 453.91898040771486 128.558 z" cy="227.11659999999995" cx="502.20823364257814" j="9" val="-2300" barHeight="-98.55959999999997" barWidth="9.657850646972657"></path><path d="M 502.20823364257814 128.558 L 502.20823364257814 173.98039999999997 C 502.20823364257814 176.98039999999997 505.20823364257814 179.98039999999997 508.20823364257814 179.98039999999997 L 508.20823364257814 179.98039999999997 C 510.03715896606445 179.98039999999997 511.86608428955077 176.98039999999997 511.86608428955077 173.98039999999997 L 511.86608428955077 128.558 z " fill="var(--color-secondary)" fill-opacity="1" stroke="var(--color-secondary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="1" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 502.20823364257814 128.558 L 502.20823364257814 173.98039999999997 C 502.20823364257814 176.98039999999997 505.20823364257814 179.98039999999997 508.20823364257814 179.98039999999997 L 508.20823364257814 179.98039999999997 C 510.03715896606445 179.98039999999997 511.86608428955077 176.98039999999997 511.86608428955077 173.98039999999997 L 511.86608428955077 128.558 z " pathFrom="M 502.20823364257814 128.558 L 502.20823364257814 128.558 L 511.86608428955077 128.558 L 511.86608428955077 128.558 L 511.86608428955077 128.558 L 511.86608428955077 128.558 L 511.86608428955077 128.558 L 502.20823364257814 128.558 z" cy="179.97939999999997" cx="550.4974868774414" j="10" val="-1200" barHeight="-51.42239999999999" barWidth="9.657850646972657"></path><path d="M 550.4974868774414 128.558 L 550.4974868774414 229.68799999999996 C 550.4974868774414 232.68799999999996 553.4974868774414 235.68799999999996 556.4974868774414 235.68799999999996 L 556.4974868774414 235.68799999999996 C 558.3264122009277 235.68799999999996 560.155337524414 232.68799999999996 560.155337524414 229.68799999999996 L 560.155337524414 128.558 z " fill="var(--color-secondary)" fill-opacity="1" stroke="var(--color-secondary)" stroke-opacity="1" stroke-linecap="square" stroke-width="0" stroke-dasharray="0" class="apexcharts-bar-area " index="1" clip-path="url(#gridRectBarMaskjo3nmv1m)" pathTo="M 550.4974868774414 128.558 L 550.4974868774414 229.68799999999996 C 550.4974868774414 232.68799999999996 553.4974868774414 235.68799999999996 556.4974868774414 235.68799999999996 L 556.4974868774414 235.68799999999996 C 558.3264122009277 235.68799999999996 560.155337524414 232.68799999999996 560.155337524414 229.68799999999996 L 560.155337524414 128.558 z " pathFrom="M 550.4974868774414 128.558 L 550.4974868774414 128.558 L 560.155337524414 128.558 L 560.155337524414 128.558 L 560.155337524414 128.558 L 560.155337524414 128.558 L 560.155337524414 128.558 L 550.4974868774414 128.558 z" cy="235.68699999999995" cx="598.7867401123046" j="11" val="-2500" barHeight="-107.12999999999998" barWidth="9.657850646972657"></path><g class="apexcharts-bar-goals-markers"><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g><g className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskjo3nmv1m)"></g></g></g><g class="apexcharts-datalabels" data:realIndex="0"></g><g class="apexcharts-datalabels" data:realIndex="1"></g></g><line x1="0" y1="0" x2="579.4710388183594" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line><line x1="0" y1="0" x2="579.4710388183594" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line><g class="apexcharts-xaxis" transform="translate(0, 0)"><g class="apexcharts-xaxis-texts-g" transform="translate(0, -4)"><text x="24.14462661743164" y="285.11199999999997" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-xaxis-label " style="font-family: inherit;"><tspan>Jan</tspan><title>Jan</title></text><text x="72.43387985229492" y="285.11199999999997" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-xaxis-label " style="font-family: inherit;"><tspan>Feb</tspan><title>Feb</title></text><text x="120.7231330871582" y="285.11199999999997" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-xaxis-label " style="font-family: inherit;"><tspan>Mar</tspan><title>Mar</title></text><text x="169.01238632202148" y="285.11199999999997" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-xaxis-label " style="font-family: inherit;"><tspan>Apr</tspan><title>Apr</title></text><text x="217.30163955688477" y="285.11199999999997" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-xaxis-label " style="font-family: inherit;"><tspan>May</tspan><title>May</title></text><text x="265.59089279174805" y="285.11199999999997" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-xaxis-label " style="font-family: inherit;"><tspan>Jun</tspan><title>Jun</title></text><text x="313.8801460266113" y="285.11199999999997" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-xaxis-label " style="font-family: inherit;"><tspan>Jul</tspan><title>Jul</title></text><text x="362.1693992614746" y="285.11199999999997" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-xaxis-label " style="font-family: inherit;"><tspan>Aug</tspan><title>Aug</title></text><text x="410.4586524963379" y="285.11199999999997" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-xaxis-label " style="font-family: inherit;"><tspan>Sep</tspan><title>Sep</title></text><text x="458.7479057312012" y="285.11199999999997" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-xaxis-label " style="font-family: inherit;"><tspan>Oct</tspan><title>Oct</title></text><text x="507.03715896606445" y="285.11199999999997" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-xaxis-label " style="font-family: inherit;"><tspan>Nov</tspan><title>Nov</title></text><text x="555.3264122009277" y="285.11199999999997" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-family="inherit" font-weight="400" fill="#adb0bb" class="apexcharts-text apexcharts-xaxis-label " style="font-family: inherit;"><tspan>Dec</tspan><title>Dec</title></text></g></g><g class="apexcharts-yaxis-annotations"></g><g class="apexcharts-xaxis-annotations"></g><g class="apexcharts-point-annotations"></g></g></svg><div class="apexcharts-legend" style="max-height: 164px;"></div><div class="apexcharts-tooltip apexcharts-theme-dark" style="left: 391.817px; top: 231.859px;"><div class="apexcharts-tooltip-title" style="font-family: inherit; font-size: 12px;">Dec</div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-0" style="order: 1; display: none;"><span class="apexcharts-tooltip-marker" shape="circle" style="color: var(--color-secondary);"></span><div class="apexcharts-tooltip-text" style="font-family: inherit; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label">Expense this month: </span><span class="apexcharts-tooltip-text-y-value">-2500k</span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-1 apexcharts-active" style="order: 2; display: flex;"><span class="apexcharts-tooltip-marker" shape="circle" style="color: var(--color-secondary);"></span><div class="apexcharts-tooltip-text" style="font-family: inherit; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label">Expense this month: </span><span class="apexcharts-tooltip-text-y-value">-2500k</span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div></div><div class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-dark"><div class="apexcharts-yaxistooltip-text"></div></div></div></div>
										</div>
									</div>
								</div>
							</div>
							<!---Revenu Update / Yearly Breakups Cards End--->

							<!---Yearly Breakups Cards--->
							<div class="lg:col-span-4 md:col-span-12 sm:col-span-12 col-span-12">
								<div class="grid grid-cols-12 gap-6">
									<div class="lg:col-span-12 md:col-span-6 sm:col-span-12 col-span-12">
										<div class="card">
											<div class="card-body">
												<div class="grid grid-cols-12 items-center">
													<div class="lg:col-span-8 md:col-span-8 col-span-8">
														<h5 class="card-title mb-4">
															Yearly
															Breakup
														</h5>
														<h4 class="text-xl mb-3">$36,358</h4>
														<div class="flex items-center mb-3 gap-2">
															<span class="rounded-full p-1 bg-lightsuccess dark:bg-darksuccess flex items-center justify-center ">
																<i class="ti ti-arrow-up-left text-success"></i>
															</span>
															<p class="text-dark dark:text-white  mb-0">+9%</p>
															<p class=" dark:text-darklink mb-0 ">last
																year</p>
														</div>
														<div class="flex gap-4 items-center">
															<div class="flex items-center">
																<i class="ti ti-point-filled text-primary text-xl me-1"></i>
																<span class="text-xs dark:text-darklink">2023</span>
															</div>
															<div class="flex items-center">
																<i class="ti ti-point-filled text-gray-300 text-xl me-1"></i>
																<span class="text-xs dark:text-darklink">2024</span>
															</div>
															<div class="flex items-center">
																<i class="ti ti-point-filled text-secondary text-xl me-1"></i>
																<span class="text-xs dark:text-darklink">2025</span>
															</div>
														</div>
													</div>
													<div class="lg:col-span-4 md:col-span-4 col-span-4">
														<div class="flex justify-center items-center">
															<div id="breakup" style="min-height: 173px;" class=""><div id="apexcharts3rf6v6o2" class="apexcharts-canvas apexcharts3rf6v6o2 apexcharts-theme-light" style="width: 300px; height: 173px;"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)" width="300" height="173"><foreignObject x="0" y="0" width="300" height="173"><style type="text/css">
      .apexcharts-flip-y {
        transform: scaleY(-1) translateY(-100%);
        transform-origin: top;
        transform-box: fill-box;
      }
      .apexcharts-flip-x {
        transform: scaleX(-1);
        transform-origin: center;
        transform-box: fill-box;
      }
      .apexcharts-legend {
        display: flex;
        overflow: auto;
        padding: 0 10px;
      }
      .apexcharts-legend.apexcharts-legend-group-horizontal {
        flex-direction: column;
      }
      .apexcharts-legend-group {
        display: flex;
      }
      .apexcharts-legend-group-vertical {
        flex-direction: column-reverse;
      }
      .apexcharts-legend.apx-legend-position-bottom, .apexcharts-legend.apx-legend-position-top {
        flex-wrap: wrap
      }
      .apexcharts-legend.apx-legend-position-right, .apexcharts-legend.apx-legend-position-left {
        flex-direction: column;
        bottom: 0;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-left, .apexcharts-legend.apx-legend-position-top.apexcharts-align-left, .apexcharts-legend.apx-legend-position-right, .apexcharts-legend.apx-legend-position-left {
        justify-content: flex-start;
        align-items: flex-start;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-center, .apexcharts-legend.apx-legend-position-top.apexcharts-align-center {
        justify-content: center;
        align-items: center;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-right, .apexcharts-legend.apx-legend-position-top.apexcharts-align-right {
        justify-content: flex-end;
        align-items: flex-end;
      }
      .apexcharts-legend-series {
        cursor: pointer;
        line-height: normal;
        display: flex;
        align-items: center;
      }
      .apexcharts-legend-text {
        position: relative;
        font-size: 14px;
      }
      .apexcharts-legend-text *, .apexcharts-legend-marker * {
        pointer-events: none;
      }
      .apexcharts-legend-marker {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        margin-right: 1px;
      }

      .apexcharts-legend-series.apexcharts-no-click {
        cursor: auto;
      }
      .apexcharts-legend .apexcharts-hidden-zero-series, .apexcharts-legend .apexcharts-hidden-null-series {
        display: none !important;
      }
      .apexcharts-inactive-legend {
        opacity: 0.45;
      }

    </style></foreignObject><g class="apexcharts-inner apexcharts-graphical" transform="translate(65, 0)"><defs><clipPath id="gridRectMask3rf6v6o2"><rect width="176" height="176" x="-3" y="-3" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectBarMask3rf6v6o2"><rect width="176" height="176" x="-3" y="-3" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectMarkerMask3rf6v6o2"><rect width="170" height="170" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="forecastMask3rf6v6o2"></clipPath><clipPath id="nonForecastMask3rf6v6o2"></clipPath><filter id="SvgjsFilter1011" filterUnits="userSpaceOnUse" width="200%" height="200%" x="-50%" y="-50%"><feColorMatrix id="SvgjsFeColorMatrix1010" result="brightness" in="SourceGraphic" type="matrix" values="
          2 0 0 0 0
          0 2 0 0 0
          0 0 2 0 0
          0 0 0 1 0
        "></feColorMatrix></filter></defs><g class="apexcharts-pie"><g transform="translate(0, 0) scale(1)"><circle r="57.69512195121952" cx="85" cy="85" fill="transparent"></circle><g class="apexcharts-slices"><g class="apexcharts-series apexcharts-pie-series" seriesName="2023" rel="1" data:realIndex="0"><path d="M 85 8.073170731707307 A 76.92682926829269 76.92682926829269 0 0 1 141.42933928710283 137.28256620417636 L 127.32200446532713 124.21192465313229 A 57.69512195121952 57.69512195121952 0 0 0 85 27.30487804878048 L 85 8.073170731707307 z " fill="var(--color-primary)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="butt" stroke-width="0" stroke-dasharray="0" class="apexcharts-pie-area apexcharts-donut-slice-0" index="0" j="0" data:angle="132.81553398058253" data:startAngle="0" data:strokeWidth="0" data:value="38" data:pathOrig="M 85 8.073170731707307 A 76.92682926829269 76.92682926829269 0 0 1 141.42933928710283 137.28256620417636 L 127.32200446532713 124.21192465313229 A 57.69512195121952 57.69512195121952 0 0 0 85 27.30487804878048 L 85 8.073170731707307 z "></path></g><g class="apexcharts-series apexcharts-pie-series" seriesName="2022" rel="2" data:realIndex="1"><path d="M 141.42933928710283 137.28256620417636 A 76.92682926829269 76.92682926829269 0 0 1 8.153667768642634 81.4817214634287 L 27.365250826481976 82.36129109757152 A 57.69512195121952 57.69512195121952 0 0 0 127.32200446532713 124.21192465313229 L 141.42933928710283 137.28256620417636 z " fill="var(--color-lightprimary)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="butt" stroke-width="0" stroke-dasharray="0" class="apexcharts-pie-area apexcharts-donut-slice-1" index="0" j="1" data:angle="139.8058252427184" data:startAngle="132.81553398058253" data:strokeWidth="0" data:value="40" data:pathOrig="M 141.42933928710283 137.28256620417636 A 76.92682926829269 76.92682926829269 0 0 1 8.153667768642634 81.4817214634287 L 27.365250826481976 82.36129109757152 A 57.69512195121952 57.69512195121952 0 0 0 127.32200446532713 124.21192465313229 L 141.42933928710283 137.28256620417636 z "></path></g><g class="apexcharts-series apexcharts-pie-series" seriesName="2025" rel="3" data:realIndex="2"><path d="M 8.153667768642634 81.4817214634287 A 76.92682926829269 76.92682926829269 0 0 1 84.98657373552963 8.07317190336991 L 84.98993030164723 27.304878927527433 A 57.69512195121952 57.69512195121952 0 0 0 27.365250826481976 82.36129109757152 L 8.153667768642634 81.4817214634287 z " fill="var(--color-secondary)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="butt" stroke-width="0" stroke-dasharray="0" class="apexcharts-pie-area apexcharts-donut-slice-2" index="0" j="2" data:angle="87.37864077669906" data:startAngle="272.62135922330094" data:strokeWidth="0" data:value="25" data:pathOrig="M 8.153667768642634 81.4817214634287 A 76.92682926829269 76.92682926829269 0 0 1 84.98657373552963 8.07317190336991 L 84.98993030164723 27.304878927527433 A 57.69512195121952 57.69512195121952 0 0 0 27.365250826481976 82.36129109757152 L 8.153667768642634 81.4817214634287 z "></path></g></g></g></g><line x1="0" y1="0" x2="170" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line><line x1="0" y1="0" x2="170" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line></g><g class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)" style="opacity: 1;"></g><g class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g></svg><div class="apexcharts-legend"></div><div class="apexcharts-tooltip apexcharts-theme-dark" style="left: 83.5703px; top: -30.125px;"><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-0" style="order: 1; display: none;"><span class="apexcharts-tooltip-marker" shape="circle" style="color: var(--color-secondary);"></span><div class="apexcharts-tooltip-text" style="font-family: inherit; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label">2025: </span><span class="apexcharts-tooltip-text-y-value">25</span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-1" style="order: 2; display: none;"><span class="apexcharts-tooltip-marker" shape="circle" style="color: var(--color-secondary);"></span><div class="apexcharts-tooltip-text" style="font-family: inherit; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label">2025: </span><span class="apexcharts-tooltip-text-y-value">25</span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-2 apexcharts-active" style="order: 3; display: flex;"><span class="apexcharts-tooltip-marker" shape="circle" style="color: var(--color-secondary);"></span><div class="apexcharts-tooltip-text" style="font-family: inherit; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label">2025: </span><span class="apexcharts-tooltip-text-y-value">25</span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div></div></div></div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="lg:col-span-12 md:col-span-6 sm:col-span-12 col-span-12">
										<div class="card">
											<div class="card-body pb-3">
												<div class="grid grid-cols-12 gap-6">
													<div class="lg:col-span-8 md:col-span-8  col-span-8">
														<h5 class="card-title mb-4">
															Monthly
															Earnings
														</h5>
														<h4 class="text-xl mb-3">$6,820</h4>
														<div class="flex items-center mb-3 gap-2">
															<span class="rounded-full p-1 bg-lighterror dark:bg-darkerror flex items-center justify-center ">
																<i class="ti ti-arrow-down-right text-error"></i>
															</span>
															<p class="text-dark dark:text-white  mb-0">+9%</p>
															<p class=" dark:text-darklink mb-0 ">last
																year</p>
														</div>
													</div>
													<div class="lg:col-span-4 md:col-span-4 col-span-4">
														<div class="flex justify-end">
															<div class="text-white bg-secondary rounded-full h-11 w-11 flex items-center justify-center">
																<i class="ti ti-currency-dollar text-xl"></i>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div id="earning" style="min-height: 60px;"><div id="apexchartssparkline3" class="apexcharts-canvas apexchartssparkline3 apexcharts-theme-light" style="width: 328px; height: 60px;"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)" width="328" height="60"><foreignObject x="0" y="0" width="328" height="60"><style type="text/css">
      .apexcharts-flip-y {
        transform: scaleY(-1) translateY(-100%);
        transform-origin: top;
        transform-box: fill-box;
      }
      .apexcharts-flip-x {
        transform: scaleX(-1);
        transform-origin: center;
        transform-box: fill-box;
      }
      .apexcharts-legend {
        display: flex;
        overflow: auto;
        padding: 0 10px;
      }
      .apexcharts-legend.apexcharts-legend-group-horizontal {
        flex-direction: column;
      }
      .apexcharts-legend-group {
        display: flex;
      }
      .apexcharts-legend-group-vertical {
        flex-direction: column-reverse;
      }
      .apexcharts-legend.apx-legend-position-bottom, .apexcharts-legend.apx-legend-position-top {
        flex-wrap: wrap
      }
      .apexcharts-legend.apx-legend-position-right, .apexcharts-legend.apx-legend-position-left {
        flex-direction: column;
        bottom: 0;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-left, .apexcharts-legend.apx-legend-position-top.apexcharts-align-left, .apexcharts-legend.apx-legend-position-right, .apexcharts-legend.apx-legend-position-left {
        justify-content: flex-start;
        align-items: flex-start;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-center, .apexcharts-legend.apx-legend-position-top.apexcharts-align-center {
        justify-content: center;
        align-items: center;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-right, .apexcharts-legend.apx-legend-position-top.apexcharts-align-right {
        justify-content: flex-end;
        align-items: flex-end;
      }
      .apexcharts-legend-series {
        cursor: pointer;
        line-height: normal;
        display: flex;
        align-items: center;
      }
      .apexcharts-legend-text {
        position: relative;
        font-size: 14px;
      }
      .apexcharts-legend-text *, .apexcharts-legend-marker * {
        pointer-events: none;
      }
      .apexcharts-legend-marker {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        margin-right: 1px;
      }

      .apexcharts-legend-series.apexcharts-no-click {
        cursor: auto;
      }
      .apexcharts-legend .apexcharts-hidden-zero-series, .apexcharts-legend .apexcharts-hidden-null-series {
        display: none !important;
      }
      .apexcharts-inactive-legend {
        opacity: 0.45;
      }

    </style></foreignObject><rect width="0" height="0" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fefefe"></rect><g class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g class="apexcharts-yaxis" rel="0" transform="translate(-18, 0)"></g><g class="apexcharts-inner apexcharts-graphical" transform="translate(0, 1)"><defs><clipPath id="gridRectMaskk1t9ltzbk"><rect width="334" height="64" x="-3" y="-3" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectBarMaskk1t9ltzbk"><rect width="334" height="64" x="-3" y="-3" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectMarkerMaskk1t9ltzbk"><rect width="328" height="58" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="forecastMaskk1t9ltzbk"></clipPath><clipPath id="nonForecastMaskk1t9ltzbk"></clipPath><linearGradient x1="0" y1="0" x2="0" y2="1" id="SvgjsLinearGradient1005"><stop stop-opacity="0.1" stop-color="var(--color-secondary)" offset="0.2"></stop><stop stop-opacity="0" stop-color="" offset="1.8"></stop><stop stop-opacity="0" stop-color="" offset="1"></stop></linearGradient></defs><line x1="0" y1="0" x2="0" y2="58" stroke="#b6b6b6" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-xcrosshairs" x="0" y="0" width="1" height="58" fill="#b1b9c4" filter="none" fill-opacity="0.9" stroke-width="1"></line><g class="apexcharts-grid"><g class="apexcharts-gridlines-horizontal" style="display: none;"><line x1="0" y1="0" x2="328" y2="0" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line x1="0" y1="29" x2="328" y2="29" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line x1="0" y1="58" x2="328" y2="58" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line></g><g class="apexcharts-gridlines-vertical" style="display: none;"></g><line x1="0" y1="58" x2="328" y2="58" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line><line x1="0" y1="1" x2="0" y2="58" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line></g><g class="apexcharts-grid-borders" style="display: none;"></g><g class="apexcharts-area-series apexcharts-plot-series"><g class="apexcharts-series" zIndex="0" seriesName="Earnings" data:longestSeries="true" rel="1" data:realIndex="0"><path d="M 0 43.5C 19.133333333333333 43.5 35.53333333333334 19.72 54.66666666666667 19.72C 73.80000000000001 19.72 90.20000000000002 46.4 109.33333333333334 46.4C 128.46666666666667 46.4 144.86666666666667 34.8 164 34.8C 183.13333333333333 34.8 199.53333333333336 51.04 218.66666666666669 51.04C 237.8 51.04 254.20000000000005 24.36 273.33333333333337 24.36C 292.4666666666667 24.36 308.8666666666667 46.4 328 46.4C 328 46.4 328 46.4 328 58 L 0 58z" fill="url(#SvgjsLinearGradient1005)" fill-opacity="1" stroke="none" stroke-opacity="1" stroke-linecap="butt" stroke-width="0" stroke-dasharray="0" class="apexcharts-area" index="0" clip-path="url(#gridRectMaskk1t9ltzbk)" pathTo="M 0 43.5C 19.133333333333333 43.5 35.53333333333334 19.72 54.66666666666667 19.72C 73.80000000000001 19.72 90.20000000000002 46.4 109.33333333333334 46.4C 128.46666666666667 46.4 144.86666666666667 34.8 164 34.8C 183.13333333333333 34.8 199.53333333333336 51.04 218.66666666666669 51.04C 237.8 51.04 254.20000000000005 24.36 273.33333333333337 24.36C 292.4666666666667 24.36 308.8666666666667 46.4 328 46.4C 328 46.4 328 46.4 328 58 L 0 58z" pathFrom="M 0 58 L 0 58 L 54.66666666666667 58 L 109.33333333333334 58 L 164 58 L 218.66666666666669 58 L 273.33333333333337 58 L 328 58z"></path><path d="M 0 43.5C 19.133333333333333 43.5 35.53333333333334 19.72 54.66666666666667 19.72C 73.80000000000001 19.72 90.20000000000002 46.4 109.33333333333334 46.4C 128.46666666666667 46.4 144.86666666666667 34.8 164 34.8C 183.13333333333333 34.8 199.53333333333336 51.04 218.66666666666669 51.04C 237.8 51.04 254.20000000000005 24.36 273.33333333333337 24.36C 292.4666666666667 24.36 308.8666666666667 46.4 328 46.4" fill="none" fill-opacity="1" stroke="var(--color-secondary)" stroke-opacity="1" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" class="apexcharts-area" index="0" clip-path="url(#gridRectMaskk1t9ltzbk)" pathTo="M 0 43.5C 19.133333333333333 43.5 35.53333333333334 19.72 54.66666666666667 19.72C 73.80000000000001 19.72 90.20000000000002 46.4 109.33333333333334 46.4C 128.46666666666667 46.4 144.86666666666667 34.8 164 34.8C 183.13333333333333 34.8 199.53333333333336 51.04 218.66666666666669 51.04C 237.8 51.04 254.20000000000005 24.36 273.33333333333337 24.36C 292.4666666666667 24.36 308.8666666666667 46.4 328 46.4" pathFrom="M 0 58 L 0 58 L 54.66666666666667 58 L 109.33333333333334 58 L 164 58 L 218.66666666666669 58 L 273.33333333333337 58 L 328 58" fill-rule="evenodd"></path><g class="apexcharts-series-markers-wrap apexcharts-hidden-element-shown" data:realIndex="0"><g class="apexcharts-series-markers"><path d="M 0, 0 
           m -0, 0 
           a 0,0 0 1,0 0,0 
           a 0,0 0 1,0 -0,0" fill="var(--color-secondary)" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="0" cy="0" shape="circle" class="apexcharts-marker wbhlexfvm no-pointer-events" default-marker-size="0"></path></g></g></g><g class="apexcharts-datalabels" data:realIndex="0"></g></g><line x1="0" y1="0" x2="328" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line><line x1="0" y1="0" x2="328" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line><g class="apexcharts-xaxis" transform="translate(0, 0)"><g class="apexcharts-xaxis-texts-g" transform="translate(0, -4)"></g></g><g class="apexcharts-yaxis-annotations"></g><g class="apexcharts-xaxis-annotations"></g><g class="apexcharts-point-annotations"></g></g></svg><div class="apexcharts-legend" style="max-height: 30px;"></div><div class="apexcharts-tooltip apexcharts-theme-dark"><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-0" style="order: 1;"><span class="apexcharts-tooltip-marker" shape="circle" style="color: var(--color-secondary);"></span><div class="apexcharts-tooltip-text" style="font-family: inherit; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div></div><div class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-dark"><div class="apexcharts-yaxistooltip-text"></div></div></div></div>
										</div>
									</div>
								</div>
							</div>
							<!---Yearly Breakups Cards End--->

							<!--Recent Transactions Card -->
							<div class="lg:col-span-4 md:col-span-6 sm:col-span-12 col-span-12">
								<div class="card">
									<div class="card-body pb-8">
										<h5 class="card-title">Recent Transactions
										</h5>
										<p class="card-subtitle mb-11 block">How to Secure Recent
											Transactions</p>

										<div class="mt-6">
											<!-- Item -->
											<div class="flex gap-x-3" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000">
												<div class="w-1/4 text-end">
													<span class="">09:30</span>
												</div>
												<div class="relative last:after:hidden after:absolute after:top-7 after:bottom-0 after:start-3.5 after:w-px after:-translate-x-[0.5px] after:bg-border dark:after:bg-darkborder">
													<div class="relative z-10 w-7 h-7 flex justify-center items-center">
														<div class="h-3 w-3 rounded-full bg-transparent border-2 border-primary">
														</div>
													</div>
												</div>
												<div class="w-1/4 grow pt-0.5 pb-6">
													<p class="">
														Payment received from John Doe of $385.90
													</p>
												</div>
											</div>
											<!-- End Item -->
											<!-- Item -->
											<div class="flex gap-x-3" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
												<div class="w-1/4 text-end">
													<span class="">10:00 am
													</span>
												</div>
												<div class="relative last:after:hidden after:absolute after:top-7 after:bottom-0 after:start-3.5 after:w-px after:-translate-x-[0.5px] after:bg-border dark:after:bg-darkborder">
													<div class="relative z-10 w-7 h-7 flex justify-center items-center">
														<div class="h-3 w-3 rounded-full bg-transparent border-2 border-info">
														</div>
													</div>
												</div>
												<div class="w-1/4 grow pt-0.5 pb-6">
													<h6>New sale
														recorded </h6>
													<a href="javascript:void(0)" class=" text-primary">
														#ML-3467
													</a>
												</div>
											</div>
											<!-- End Item -->
											<!-- Item -->
											<div class="flex gap-x-3" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
												<div class="w-1/4 text-end">
													<span class="">12:00 am</span>
												</div>
												<div class="relative last:after:hidden after:absolute after:top-7 after:bottom-0 after:start-3.5 after:w-px after:-translate-x-[0.5px] after:bg-border dark:after:bg-darkborder">
													<div class="relative z-10 w-7 h-7 flex justify-center items-center">
														<div class="h-3 w-3 rounded-full bg-transparent border-2 border-success">
														</div>
													</div>
												</div>
												<div class="w-1/4 grow pt-0.5 pb-6">
													<p class="">
														Payment was made of $64.95 to Michael
													</p>
												</div>
											</div>
											<!-- End Item -->
											<!-- Item -->
											<div class="flex gap-x-3" data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000">
												<div class="w-1/4 text-end">
													<span class="">09:30 am</span>
												</div>
												<div class="relative last:after:hidden after:absolute after:top-7 after:bottom-0 after:start-3.5 after:w-px after:-translate-x-[0.5px] after:bg-border dark:after:bg-darkborder">
													<div class="relative z-10 w-7 h-7 flex justify-center items-center">
														<div class="h-3 w-3 rounded-full bg-transparent border-2 border-warning">
														</div>
													</div>
												</div>
												<div class="w-1/4 grow pt-0.5 pb-6">
													<h6>New sale
														recorded </h6>
													<a href="javascript:void(0)" class=" text-primary">
														#ML-3467
													</a>
												</div>
											</div>
											<!-- End Item -->
											<!-- Item -->
											<div class="flex gap-x-3" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1000">
												<div class="w-1/4 text-end">
													<span class="">09:30 am</span>
												</div>
												<div class="relative last:after:hidden after:absolute after:top-7 after:bottom-0 after:start-3.5 after:w-px after:-translate-x-[0.5px] after:bg-border dark:after:bg-darkborder">
													<div class="relative z-10 w-7 h-7 flex justify-center items-center">
														<div class="h-3 w-3 rounded-full bg-transparent border-2 border-error">
														</div>
													</div>
												</div>
												<div class="w-1/4 grow pt-0.5 pb-6">
													<h6>New sale
														recorded </h6>
													<a href="javascript:void(0)" class=" text-primary">
														#ML-3467
													</a>
												</div>
											</div>
											<!-- End Item -->
											<!-- Item -->
											<div class="flex gap-x-3" data-aos="fade-up" data-aos-delay="600" data-aos-duration="1000">
												<div class="w-1/4 text-end">
													<span class="">12:00 am</span>
												</div>
												<div class="relative last:after:hidden after:absolute after:top-7 after:bottom-0 after:start-3.5 after:w-px after:-translate-x-[0.5px]  ">
													<div class="relative z-10 w-7 h-7 flex justify-center items-center">
														<div class="h-3 w-3 rounded-full bg-transparent border-2 border-success">
														</div>
													</div>
												</div>
												<div class="w-1/4 grow pt-0.5">
													<p class="">
														Payment Done
													</p>
												</div>
											</div>
											<!-- End Item -->
										</div>
									</div>
								</div>
							</div>
							<!--Recent Transactions Card End-->

							<!---Product Performance Cards--->
							<div class="lg:col-span-8 md:col-span-6 sm:col-span-12 col-span-12">
								<div class="card">
									<div class="card-body pb-1">
										<h5 class="card-title mb-4">Product Performance</h5>

										<div class="flex flex-col">
											<div class="-m-1.5 overflow-x-auto">
												<div class="p-1.5 min-w-full inline-block align-middle">
													<div class="overflow-hidden">
														<table class="min-w-full divide-y divide-border dark:divide-darkborder">
															<thead>
																<tr>
																	<th scope="col" class="text-left rtl:text-right p-4 ps-0 font-semibold text-dark dark:text-white ">
																		Id</th>
																	<th scope="col" class="text-left rtl:text-right p-4 font-semibold text-dark dark:text-white ">
																		Assigned</th>
																	<th scope="col" class="text-left rtl:text-right p-4 font-semibold text-dark dark:text-white ">
																		Name</th>
																	<th scope="col" class="text-left rtl:text-right p-4 font-semibold text-dark dark:text-white ">
																		Priority</th>
																	<th scope="col" class="text-right rtl:text-left p-4 font-semibold text-dark dark:text-white ">
																		Budget</th>
																</tr>
															</thead>
															<tbody class="divide-y divide-border dark:divide-darkborder">
																<tr>
																	<td class="p-4 ps-0 whitespace-nowrap">
																		<h6>1</h6>
																	</td>
																	<td class="p-4 whitespace-nowrap">
																		<div>
																			<h6 class="mb-1">
																				Sunil Joshi</h6>
																			<p class="text-xs  dark:text-darklink">
																				Web Designer
																			</p>
																		</div>
																	</td>
																	<td class=" whitespace-nowrap  dark:text-darklink p-4">
																		Elite Admin
																	</td>
																	<td class="p-4">
																		<span class="badge-md bg-primary rounded-full text-white">Low</span>
																	</td>
																	<td class=" whitespace-nowrap  dark:text-darklink p-4 text-right rtl:text-left">
																		$3.9K</td>
																</tr>
																<tr>
																	<td class="p-4 ps-0 whitespace-nowrap">
																		<h6>2</h6>
																	</td>
																	<td class="p-4 whitespace-nowrap">
																		<div>
																			<h6 class="mb-1">
																				Andrew McDownland</h6>
																			<p class="text-xs  dark:text-darklink">
																				Project Manager
																			</p>
																		</div>
																	</td>
																	<td class=" whitespace-nowrap  dark:text-darklink p-4">
																		Real Homes WP Theme
																	</td>
																	<td class="p-4">
																		<span class="badge-md bg-secondary rounded-full text-white">Medium</span>
																	</td>
																	<td class="  whitespace-nowrap  dark:text-darklink p-4 text-right rtl:text-left">
																		$24.5K</td>
																</tr>
																<tr>
																	<td class="p-4 ps-0 whitespace-nowrap">
																		<h6>3</h6>
																	</td>
																	<td class="p-4 whitespace-nowrap">
																		<div>
																			<h6 class="mb-1">
																				Christopher Jamil</h6>
																			<p class="text-xs  dark:text-darklink">
																				Project Manager
																			</p>
																		</div>
																	</td>
																	<td class=" whitespace-nowrap  dark:text-darklink p-4">
																		MedicalPro WP Theme
																	</td>
																	<td class="p-4">
																		<span class="badge-md bg-error rounded-full text-white">High</span>
																	</td>
																	<td class=" whitespace-nowrap  dark:text-darklink p-4 text-right rtl:text-left">
																		$12.8K</td>
																</tr>
																<tr>
																	<td class="p-4 ps-0 whitespace-nowrap">
																		<h6>4</h6>
																	</td>
																	<td class="p-4 whitespace-nowrap">
																		<div>
																			<h6 class="mb-1">
																				Nirav Joshi</h6>
																			<p class="text-xs  dark:text-darklink">
																				Frontend Engineer
																			</p>
																		</div>
																	</td>
																	<td class=" whitespace-nowrap  dark:text-darklink p-4">
																		Hosting Press HTML
																	</td>
																	<td class="p-4">
																		<span class="badge-md bg-success rounded-full text-white">Critical
																		</span>
																	</td>
																	<td class=" whitespace-nowrap  dark:text-darklink p-4 text-right rtl:text-left">
																		$4.8K</td>
																</tr>
																<tr>
																	<td class="p-4 ps-0 whitespace-nowrap">
																		<h6>5</h6>
																	</td>
																	<td class="p-4 whitespace-nowrap">
																		<div>
																			<h6 class="mb-1">
																				Micheal Doe</h6>
																			<p class="text-xs  dark:text-darklink">
																				Content Writer
																			</p>
																		</div>
																	</td>
																	<td class=" whitespace-nowrap  dark:text-darklink p-4">
																		Helping Hands WP Theme</td>
																	<td class="p-4">
																		<span class="badge-md bg-primary rounded-full text-white">High</span>
																	</td>
																	<td class=" whitespace-nowrap  dark:text-darklink p-4 text-right rtl:text-left">
																		$9.3K</td>
																</tr>
															</tbody>
														</table>
													</div>
												</div>
											</div>
										</div>

									</div>
								</div>
							</div>
							<!---Product Performance Cards End--->

							<div class="col-span-12">
								<p class="text-base text-center text-bodytext font-medium">Design and Developed by <a target="_blank" class="text-primary font-normal underline hover:text-primaryemphasis" href="https://tailwind-admin.com/">tailwind-admin.com</a>
								</p>
							</div>

						</div>
					</div>
				</main>
				<!-- Main Content End -->
			</div>
		</div>
		<!--end of project-->
	</main>
	<script src="./assets/js/vendor.min.js"></script>
	<script src="./assets/js/theme/app.init.js"></script>
<script src="./assets/js/theme/app.min.js"></script>
<script src="./assets/js/theme.js"></script>
<script src="./assets/libs/simplebar/dist/simplebar.min.js"></script>
<script src="./assets/libs/preline/dist/preline.js"></script>
<script src="./assets/libs/@preline/input-number/index.js"></script>
<script src="./assets/libs/@preline/tooltip/index.js"></script>
<script src="./assets/libs/@preline/stepper/index.js"></script>

<!-- solar icons -->
<script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
	<script src="./assets/libs/owl.carousel/dist/owl.carousel.min.js"></script>
	<script src="./assets/libs/apexcharts/dist/apexcharts.min.js"></script>
	<script src="./assets/js/dashboards/dashboard.js"></script>


</body></html>
