import time
import requests

def trigger_php_script():
    try:
        url = "http://localhost/medication_reminder/send_reminders.php"
        response = requests.get(url)
        print("Triggered send_reminders.php. Status:", response.status_code)
        print("Response:\n", response.text)
    except Exception as e:
        print("Error while triggering reminder script:", e)

# Run this loop every 60 seconds
while True:
    trigger_php_script()
    time.sleep(60)
