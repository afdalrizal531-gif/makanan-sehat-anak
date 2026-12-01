import qrcode
import os

link = "http://10.163.17.187:8000"

qr = qrcode.QRCode(
    version=1,
    box_size=12,
    border=4
)

qr.add_data(link)
qr.make(fit=True)

gambar = qr.make_image(
    fill_color="#176B45",
    back_color="white"
)

os.makedirs("public", exist_ok=True)
gambar.save("public/qr_piring_ceria.png")

print("QR CODE BERHASIL DIBUAT!")
print("Link:", link)
print("Lokasi: public/qr_piring_ceria.png")
