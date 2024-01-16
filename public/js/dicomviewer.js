$(function () {
  document.addEventListener('DOMContentLoaded', function() {
    const element = document.getElementById('dicomViewer');
    cornerstone.enable(element);
    cornerstoneWADOImageLoader.external.cornerstone = cornerstone;
    cornerstoneWADOImageLoader.configure({
        beforeSend: function (xhr) {
            // Konfigurasi tambahan, jika diperlukan
        }
    });
    const imageId = 'wadouri:C:/Orthanc/59/a4/59a474c3-1415-45d4-9303-9f61782a74e0.dcm';
    cornerstone.loadImage(imageId).then(function(image) {
        cornerstone.displayImage(element, image);
    });
});
});
