curl http://localhost:8000/student/1234/progress/report -o files/1234.pdf
curl http://localhost:8000/student/2345/progress/report -o files/2345.pdf
curl http://localhost:8000/student/4567/progress/report -o files/4567.pdf
curl http://localhost:8000/student/5678/progress/report -o files/5678.pdf
curl http://localhost:8000/student/6789/progress/report -o files/6789.pdf

#commanda per te run filen
cd .\download_pdfs\
.\download.bat     