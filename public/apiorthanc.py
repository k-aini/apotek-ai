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
norm        = sys.argv[1]
notrans     = sys.argv[2]
nmpasien    = sys.argv[3]

print(f"Norm: {norm}, No-trans: {notrans}, Nama Pasien: {nmpasien}")

