import obd  
import time  
import bluetooth  

class OBDReader:  
    def __init__(self, bluetooth_address):  
        self.bluetooth_address = bluetooth_address  
        self.connection = None  

    def connect(self):  
        try:  
            # Bluetooth soketi oluştur  
            sock = bluetooth.BluetoothSocket(bluetooth.RFCOMM)  
            sock.connect((self.bluetooth_address, 1))  

            # OBD bağlantısı  
            self.connection = obd.OBD(portstr=sock)  

            # Bağlantı durumunu kontrol et  
            if self.connection.is_connected():  
                print("✅ OBD Bağlantısı Başarılı!")  
                return True  
            else:  
                print("❌ OBD Bağlantısı Başarısız")  
                return False  

        except Exception as e:  
            print(f"🔴 Bağlantı Hatası: {e}")  
            return False  

    def get_coolant_temperature(self):  
        try:  
            # Motor soğutma sıcaklığı komutunu gönder  
            response = self.connection.query(obd.commands.COOLANT_TEMP)  

            # Yanıtı kontrol et  
            if not response.is_null():  
                temp = response.value  
                print(f"🌡️ Motor Soğutma Sıcaklığı: {temp}°C")  
                return temp  
            else:  
                print("❌ Sıcaklık bilgisi alınamadı")  
                return None  

        except Exception as e:  
            print(f"🔴 Sıcaklık Okuma Hatası: {e}")  
            return None  

    def continuous_temp_read(self, duration=60, interval=5):  
        print(f"📊 {duration} saniye boyunca sıcaklık okunacak...")  
        start_time = time.time()  
        
        while time.time() - start_time < duration:  
            self.get_coolant_temperature()  
            time.sleep(interval)  

    def close_connection(self):  
        try:  
            if self.connection:  
                self.connection.close()  
            print("🔌 OBD Bağlantısı Kapatıldı")  
        except Exception as e:  
            print(f"❌ Bağlantı Kapatma Hatası: {e}")  

def main():  
    # ELM327 Bluetooth MAC Adresinizi Buraya Girin  
    BLUETOOTH_MAC = "00:11:22:33:44:55"  # Kendi MAC adresinizi ekleyin  

    # OBD okuyucuyu başlat  
    obd_reader = OBDReader(BLUETOOTH_MAC)  

    try:  
        # Bağlantı kur  
        if obd_reader.connect():  
            # Anlık sıcaklık oku  
            obd_reader.get_coolant_temperature()  

            # İsteğe bağlı: Sürekli sıcaklık okuma  
            # obd_reader.continuous_temp_read()  

    except KeyboardInterrupt:  
        print("\n⏹️ Durduruldu")  
    
    finally:  
        # Bağlantıyı kapat  
        obd_reader.close_connection()  

if __name__ == "__main__":  
    main()