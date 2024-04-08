import pydicom
from PIL import Image
import sys

def dicom_to_jpeg(dicom_path, jpeg_path):
    dicom_data = pydicom.dcmread(dicom_path)
    pixel_data = dicom_data.pixel_array
    pixel_data = pixel_data.astype('uint8')
    image = Image.fromarray(pixel_data)
    image.save(jpeg_path)

if __name__ == "__main__":
    if len(sys.argv) != 3:
        print("Usage: python dicom_to_jpeg.py <input_dicom_file> <output_jpeg_file>")
        sys.exit(1)

    dicom_file_path = sys.argv[1]
    jpeg_file_path = sys.argv[2]

    dicom_to_jpeg(dicom_file_path, jpeg_file_path)
