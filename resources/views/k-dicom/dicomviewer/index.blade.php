<!DOCTYPE html>
<html>

<head>
<title><?php echo env('APP_NAME');?></title>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="{{ config('app.name') }}">
<meta name="keywords" content="{{ config('app.name') }}">
<meta name="author" content="head.itksh3semarang@gmail.com">
<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>DICOM VIEWER KSH III SEMARANG</title>

<!-- Google font-->
<link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

<script src="{{  asset('/js/viewerdicom/external/other/lodash.min.js?v=') . rand(1,99) }}"></script>
<script src="{{  asset('/js/viewerdicom/external/other/interact.js?v=') . rand(1,99) }}"></script>

<script src="{{  asset('/js/viewerdicom/external/cornerstone/cornerstone.min.js?v=') . rand(1,99) }}"></script>
<script src="{{  asset('/js/viewerdicom/external/cornerstone/dicomParser.js?v=') . rand(1,99) }}"></script>
<script src="{{  asset('/js/viewerdicom/external/cornerstone/dataDictionary.js?v=') . rand(1,99) }}"></script>

<script src="{{  asset('/js/viewerdicom/external/cornerstone/cornerstoneWADOImageLoader.bundle.min.js?v=') . rand(1,99) }}"></script>
<script src="{{  asset('/js/viewerdicom/external/threejs/customWebWorkersConfig.js?v=') . rand(1,99) }}"></script>
<script src="{{  asset('/js/viewerdicom/external/threejs/initializeWebWorkers.js?v=') . rand(1,99) }}"></script>

<script src="{{  asset('/js/viewerdicom/toolfunction.js?v=') . rand(1,99) }}"></script>
<script src="{{  asset('/js/viewerdicom/variable.js?v=') . rand(1,99) }}"></script>
<script src="{{  asset('/js/viewerdicom/mark.js?v=') . rand(1,99) }}"></script>

<script src="{{  asset('/js/viewerdicom/eventmanager.js?v=') . rand(1,99) }}"></script>

<script src="{{  asset('/js/viewerdicom/plugin/table.js?v=') . rand(1,99) }}"></script>

  <script src="{{  asset('/js/viewerdicom/viewer.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/common.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/other.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/readsome.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/onload.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/label.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/mtss.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/play_video.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/html.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/newscript/mousetool.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/newscript/scroll.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/newscript/windowlevel.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/newscript/zoom.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/newscript/rotate.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/plugin/plugin.js?v=') . rand(1,99) }}"></script>

  <script src="{{  asset('/js/viewerdicom/newscript/measure.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/newscript/angle.js?v=') . rand(1,99) }}"></script>
  <script src="{{  asset('/js/viewerdicom/external/other/html2canvas.min.js?v=') . rand(1,99) }}"></script>
  <script type="module">
    import { decodeImageFrame1 } from "{{  asset('/js/viewerdicom/external/cornerstone/decode/decodeImageFrame.js?v=') . rand(1,99) }}";
    decodeImageFrame = decodeImageFrame1;
  </script>
  <style>
    .img {
      flex: 0 0 4.0%;
      max-width: calc(min(4.0%, 50px));
      min-width: 35px;
      width: 100%;
      height: 100%;
    }

    .innerLabel {
      font-size: calc(0.4rem + 0.1*((5vw)));
    }

    /* CSS untuk gaya modal */
    .modal {
      display: none;
      position: fixed;
      z-index: 1;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.6);
    }
    .modal-content {
      background-color: #fefefe;
      margin: 15% auto;
      padding: 20px;
      border-radius: 10px;
      border: 1px solid #888;
      width: 80%;
      animation-name: modalopen;
      animation-duration: 0.5s;
    }
    @keyframes modalopen {
      from {opacity: 0}
      to {opacity: 1}
    }
    .close {
      color: #aaa;
      float: right;
      font-size: 28px;
      font-weight: bold;
      transition: 0.3s;
    }
    .close:hover,
    .close:focus {
      color: black;
      text-decoration: none;
      cursor: pointer;
    }
  </style>
</head>

<body style="background-color:#000000;" onmousewheel="/*return false;*/">
  <header class="page-header" id="page-header">
    <span id="icon-list">
      <span id="openFile_span"><img class="img" type="file" alt="開檔" id="openFile"
          src="{{  asset('/files/icon/black/openfile.png')}}" width="50" height="50"></span>
      <span id="MouseOperation_span"><img class="img VR MPR SEG" alt="平移與縮放" id="MouseOperation"
          src="{{  asset('/files/icon/black/b_Pan.png')}}" width="50" height="50"></span>
      <span id="b_Scroll_span"><img class="img MPR" alt="b_Scroll" id="b_Scroll" src="{{  asset('/files/icon/black/b_Scroll.png')}}"
          width="50" height="50"></span>
      <span id="annotation1_span"><img class="img" alt="分隔" id="annotation1"
          src="{{  asset('/files/icon/black/b_LayoutWithinViewport.png')}}" width="50" height="50"></span>
      <span id="MouseRotate_span"><img class="img MPR" alt="旋轉" id="MouseRotate"
          src="{{  asset('/files/icon/black/b_Rotate 90 degrees clockwise.png')}}" width="50" height="50"></span>
      <span id="WindowRevision_span"><img class="img VR MPR SEG" alt="Window Level" id="WindowRevision"
          src="{{  asset('/files/icon/black/b_Window.png')}}" width="50" height="50"></span>
      <span id="zoom_span"><img class="img" alt="放大鏡" id="zoom" src="{{  asset('/files/icon/black/b_Zoom.png')}}" width="50"
          height="50"></span>
      <span id="horizontal_flip_span"><img class="img" alt="水平翻轉" id="horizontal_flip"
          src="{{  asset('/files/icon/black/b_FlipHorizontally.png')}}" width="50" height="50"></span>
      <span id="vertical_flip_span"><img class="img" alt="垂直翻轉" id="vertical_flip" src="{{  asset('/files/icon/black/b_垂直翻轉.png')}}"
          width="50" height="50"></span>
      <span id="color_invert_span"><img class="img" alt="色彩反轉" id="color_invert"
          src="{{  asset('/files/icon/black/b_InvertGrayscale.png')}}" width="50" height="50"></span>
      <span id="unlink_span"><img class="img" alt="連接" id="unlink"
          src="{{  asset('/files/icon/black/b_unlink translation synchronization.png')}}" width="50" height="50"></span>
      <span style="position:relative;">
        <img class="img" id="openMeasureImg" src="{{  asset('/files/icon/black/M.png')}}" width="50" height="50">
        <div id="openMeasureDIv" style="position:absolute;left: 0;white-space:nowrap;z-index: 100;
        width: 500; display: none;background-color: black;">
          <span id="removeRuler_span">
            <img alt="清除測量" id="removeRuler" src="{{  asset('/files/icon/black/X.png')}}" width="50" height="50">
          </span>
          <span id="MeasureRuler_span">
            <img alt="測量" id="MeasureRuler" src="{{  asset('/files/icon/black/b_DistanceMeasurement.png')}}" width="50" height="50">
          </span>
          <span id="AngleRuler_span">
            <img alt="角度" id="AngleRuler" src="{{  asset('/files/icon/black/b_AngleMeasurement.png')}}" width="50" height="50">
          </span>
        </div>
      </span>

      <span id="playvideo_span"><img class="img" alt="播放" id="playvideo" src="{{  asset('/files/icon/black/b_CinePlay.png')}}"
          width="50" height="50"></span>
      <span id="MarkButton_span"><img class="img VR MPR" alt="標記" id="MarkButton" src="{{  asset('/files/icon/black/fist0.png')}}"
          width="50" height="50"></span>
      <span id="annotation_span"><img class="img" alt="標籤" id="annotation" src="{{  asset('/files/icon/black/b_Annotation.png')}}"
          width="50" height="50"></span>
      <span id="MarkupImg_span"><img class="img VR MPR" alt="AIM" id="MarkupImg"
          src="{{  asset('/files/icon/black/b_ShowReport.png')}}" width="50" height="50"></span>
    </span>
    <span id="rwdImgTag_span"> <img class="img VR MPR XML PEN" alt="RWD" id="rwdImgTag"
        src="{{  asset('/files/icon/black/b_CineTools.png')}}" style="display:none;" width="50" height="50"></span>

    <div id="GraphicStyleDiv" style="background-color:#30306044;">
      <label style="color: #ffffff;" id="GraphicColorLabel">Color：</label>
      <select id="GraphiccolorSelect" style="background-color:#929292;font-weight:bold;font-size:16px;">
        <!--<option id="Graphicselected" selected="selected">Auto</option>-->
        <option id="GraphicBlackSelect" style="color: #000000;font-weight:bold;">Black(T7)</option>
        <option id="GraphicBlueSelect" style="color: #0000FF;font-weight:bold;" selected="selected">Blue(T8)</option>
        <option id="GraphicBrownSelect" style="color: #844200;font-weight:bold;">Brown(T9)</option>
        <option id="GraphicCyanSelect" style="color: #00FFFF;font-weight:bold;">Cyan(T10)</option>
        <option id="GraphicGreenSelect" style="color: #00FF00;font-weight:bold;">Green(T11)</option>
        <option id="GraphicMagentaSelect" style="color: #FF00FF;font-weight:bold;">Magenta(T12)</option>
        <option id="GraphicOrangeSelect" style="color: #FFA500;font-weight:bold;">Orange(L1)</option>
        <option id="GraphicPurpleSelect" style="color: #663399;font-weight:bold;">Purple(L2)</option>
        <option id="GraphicRedSelect" style="color: #FF0000;font-weight:bold;">Red(L3)</option>
        <option id="GraphicYellowSelect" style="color: #FFFF00;font-weight:bold;"> Yellow(L4)</option>
        <option id="GraphicWhiteSelect" style="color: #FFFFFF;font-weight:bold;">White(L5)</option>
      </select>
    </div>
    <div id="MarkStyleDiv" style="background-color:#00306044;">
      <label style="color: #ffffff;" id="markColorLabel">Color：</label>
      <select id="MarkcolorSelect">
        <option selected="selected">Auto</option>
        <option id="WhiteSelect">White</option>
        <option id="RedSelect">Red</option>
        <option id="BlueSelect">Blue</option>
        <option id="GreenSelect">Green</option>
        <option id="YellowSelect">Yellow</option>
        <option id="BrownSelect">Brown</option>
        <option id="OrangeSelect">Orange</option>
        <option id="PurpleSelect">Purple</option>
      </select>
      <label style="color: #ffffff;" id="markAlphaLabel">Alpha<input type="text" id="markAlphaText"
          value="35" /></label>
      <label style="color: #ffffff;" id="markSizeLabel">Size<input type="text" id="markSizeText" value="0.45" /></label>
      <label style="color: #ffffff;" id="markFillLabel">Fill<input type="checkbox" checked="true" name="markFillLabel"
          id="markFillCheck"></label>
      <label style="color: #ffffff;" id="TableLabel">Table：</label>
      <select id="TableSelect">
        <option id="TableSelectNone" selected="selected">None</option>
        <option id="DICOMTagsSelect">DICOMTags</option>
        <option id="AIMSelect">AIM</option>
      </select>
      <button id="ExportButton" sytle="">Export Image</button>
      <button id="ExportButton2" sytle="">Export Dicom</button>
      <button id="ExportButton3" sytle="">Save This Workspace</button>
      <button id="ClearMarkupButton" sytle="">Clear Markup</button>
    </div>

    <div id="SplitViewportDiv" style="background-color:#4D000044;">
      <font color="white">1x1:<input type="radio" class="split_radio" name="split_radio" id="radio_1x1"
          checked="true" />　</font>
      <font color="white">1x2:<input type="radio" class="split_radio" name="split_radio" id="radio_1x2" />　</font>
      <font color="white">2x1:<input type="radio" class="split_radio" name="split_radio" id="radio_2x1" />　</font>
      <font color="white">2x2:<input type="radio" class="split_radio" name="split_radio" id="radio_2x2" />　</font>
      <font color="white">3x3:<input type="radio" class="split_radio" name="split_radio" id="radio_3x3" />　</font>
      <font color="white">4x4:<input type="radio" class="split_radio" name="split_radio" id="radio_4x4" />　</font>
    </div>
    <span id="WindowLevelDiv_span">
      <div id="WindowLevelDiv" style="background-color:#33666644;">
        <font color="white" id="myWC">WC：</font><input type="text" id="textWC" value="520" />
        <font color="white" id="myWW">WW：</font><input type="text" id="textWW" value="50" />
        <select id="WindowLevelSelect">
          <option id="WindowDefault" selected="selected">Default</option>
          <option id="WindowCustom">Custom</option>
          <option class="WindowSelect" id="WindowAbdomen" wc="60" ww="400">Abdomen(60,400)</option>
          <option class="WindowSelect" id="WindowAngio" wc="300" ww="600">Angio(300,600)</option>
          <option class="WindowSelect" id="WindowBone" wc="300" ww="1500">Bone(300,1500)</option>
          <option class="WindowSelect" id="WindowBrain" wc="40" ww="80">Brain(40,80)</option>
          <option class="WindowSelect" id="WindowChest" wc="40" ww="400">Chest(40,400)</option>
          <option class="WindowSelect" id="WindowLungs" wc="-400" ww="1500">Lungs(-400,1500)</option>
        </select>
      </div>
    </span>
    <font color="white" id="labelZoom">Zoom：</font><input type="text" id="textZoom" value="200" />
    <font color="white" id="labelPlay">fps：</font><input type="text" id="textPlay" value="15" />

    <input type="file" id="myfile" multiple="multiple" style='display:none'>
  </header>
  <div class="form-group" id="form-group">
    <label class="control-label col-sm-1" for="wadoURL">URL</label>
    <input type="hidden" class="form-control" name="numinstance" id="numinstance">
    <div class="container">
      <div id="LeftPicture"
        style="overflow-y: scroll;display: flex;flex-direction: column;position: absolute;z-index: 9;height:100%-50px;"
        width="100">
      </div>
    </div>
    <label id="MeasureLabel"
      style="display:none;color:red;z-index:20;position: absolute;pointer-events: none;-webkit-user-select: none; ">
      0cm
    </label>
    <label id="AngleLabel"
      style="display:none;color:red;z-index:20;position: absolute;pointer-events: none;-webkit-user-select: none; ">
      0cm
    </label>
    <div id="magnifierDiv" style="z-index:40;position: absolute;pointer-events: none;"><canvas
        id="magnifierCanvas"></canvas></div>
</body>

<div id="myModal" class="modal">
    <!-- Konten modal -->
    <div class="modal-content">
      <span class="close">&times;</span>
      <h2><center><strong>Silahkan Pilih Series dan Study</strong></center></h2>
      <!-- Select2 dropdown -->
      <div class="row">
        <div class="col-md-6">
          <label class="form-label">STUDIES</label>
          <input type="hidden" class="form-control" name="idStudy" id="idStudy">
          <input type="hidden" class="form-control" name="namapasien" id="namapasien">
          <input type="hidden" class="form-control" name="norm" id="norm">
          <select id="studies" style="width: 100%;">
          </select>
        </div>
        <br>
        <div class="col-md-6">
          <label class="form-label">SERIES</label>
          <select id="series" style="width: 100%;">
          </select>
        </div>
      </div>
      
    </div>
  </div>
@include('includes.main-js')
<script src="{{  asset('/theme/cuba/assets/js/jquery-3.5.1.min.js') }}"></script>
<script src="{{  asset('/theme/cuba/assets/js/select2/select2.full.min.js') }}"></script>
<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
</html>