import simple_orthanc
import pyodbc
import requests
import json
import sys

orthanc = simple_orthanc.Orthanc(host='localhost', port=8042, username='KSHSEMARANG', password='Ksh3sm12g')
# alltags = orthanc.get_all_dicom_tags()
# imagetype = orthanc.ImageType# patient_names = orthanc.PatientName
# print(patient_names)
# query = orthanc.select(PatientName='DIONYSIUS EDWIN BUDIYONO^TN^^^')
# print(query)

# files = orthanc.download("C:/laragon/www/simksh3semarang/public/storage/DICOM")

# Mengambil nilai argumen dari baris perintah
norm = sys.argv[1]
namapasien = sys.argv[2]

# Melakukan operasi atau pengolahan data sesuai kebutuhan
# Misalnya, mencetak nilai yang diambil dari baris perintah
print(f"Norm: {norm}, Nama Pasien: {namapasien}")

