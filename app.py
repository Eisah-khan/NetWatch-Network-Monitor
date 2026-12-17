
from flask import Flask, render_template
from flask_socketio import SocketIO, emit
from scapy.all import sniff
import random
import threading
import validators
import socket
from urllib.parse import urlparse
import requests

app = Flask(__name__)
socketio = SocketIO(app, cors_allowed_origins="*", async_mode='threading')

capture_thread = None
stop_flag = False
target_ip = ""

def classify_packet(packet):
    r = random.random()
    if r < 0.7:
        return "normal"
    elif r < 0.9:
        return "suspicious"
    else:
        return "malicious"

def packet_handler(packet):
    global stop_flag
    if stop_flag:
        return
    result = classify_packet(packet)
    socketio.emit("packet_data", {"classification": result})

def run_sniffer(ip):
    global stop_flag
    try:
        requests.get(f"http://{ip}", timeout=2)
    except:
        pass
    sniff(filter=f"host {ip}", prn=packet_handler, store=0, stop_filter=lambda x: stop_flag)

@app.route('/')
def index():
    return render_template("index.html")

@socketio.on("start_capture")
def handle_start(data):
    global capture_thread, stop_flag, target_ip
    site = data.get("site", "")
    if not validators.url(site):
        emit("invalid_site", {"error": "❌ Invalid website URL"})
        return

    try:
        domain = urlparse(site).netloc
        target_ip = socket.gethostbyname(domain)
    except:
        emit("invalid_site", {"error": "❌ Unable to resolve domain"})
        return

    stop_flag = False
    emit("reset_data", {})
    emit("status", {"msg": f"🟢 Capturing: {target_ip}"})

    def threaded_sniff():
        run_sniffer(target_ip)

    capture_thread = threading.Thread(target=threaded_sniff)
    capture_thread.daemon = True
    capture_thread.start()

@socketio.on("stop_capture")
def handle_stop():
    global stop_flag
    stop_flag = True
    emit("status", {"msg": "🛑 Stopped capturing."})
    emit("reset_data", {})

if __name__ == "__main__":
    print("✅ Server running at http://localhost:5050")
    socketio.run(app, host="127.0.0.1", port=5050)
