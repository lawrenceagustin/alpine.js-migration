import ctypes
import psutil

# ---------------------------------------------------------------
# 1. GET HOSTNAME USING Windows API (gethostname from ws2_32.dll)
# ---------------------------------------------------------------
def get_hostname():
    buffer = ctypes.create_string_buffer(256)
    ctypes.windll.ws2_32.gethostname(buffer, 256)
    return buffer.value.decode()


# ----------------------------------------------------------------------
# 2. GET MEMORY STATUS USING GlobalMemoryStatusEx from kernel32.dll
# ----------------------------------------------------------------------
class MEMORYSTATUSEX(ctypes.Structure):
    _fields_ = [
        ("dwLength", ctypes.c_ulong),
        ("dwMemoryLoad", ctypes.c_ulong),
        ("ullTotalPhys", ctypes.c_ulonglong),
        ("ullAvailPhys", ctypes.c_ulonglong),
        ("ullTotalPageFile", ctypes.c_ulonglong),
        ("ullAvailPageFile", ctypes.c_ulonglong),
        ("ullTotalVirtual", ctypes.c_ulonglong),
        ("ullAvailVirtual", ctypes.c_ulonglong),
        ("ullAvailExtendedVirtual", ctypes.c_ulonglong),
    ]

def get_memory_status():
    mem_status = MEMORYSTATUSEX()
    mem_status.dwLength = ctypes.sizeof(MEMORYSTATUSEX)

    ctypes.windll.kernel32.GlobalMemoryStatusEx(ctypes.byref(mem_status))

    total_gb = mem_status.ullTotalPhys / (1024**3)
    avail_gb = mem_status.ullAvailPhys / (1024**3)

    return total_gb, avail_gb


# -------------------------------------
# 3. GET CPU USAGE via psutil
# -------------------------------------
def get_cpu_usage():
    return psutil.cpu_percent(interval=1)


# -------------------------------------
# 4. MAIN PROGRAM OUTPUT
# -------------------------------------
def main():
    hostname = get_hostname()
    total_mem, avail_mem = get_memory_status()
    cpu_usage = get_cpu_usage()

    print("===== SysInfo Tool =====")
    print(f"Hostname: {hostname}")
    print(f"Total Physical Memory: {total_mem:.2f} GB")
    print(f"Available Physical Memory: {avail_mem:.2f} GB")
    print(f"Current CPU Usage: {cpu_usage}%")
    print("========================")


if __name__ == "__main__":
    main()
