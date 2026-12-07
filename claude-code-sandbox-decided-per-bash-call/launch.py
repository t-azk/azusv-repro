# スクリプト言語から php を起動する形（採点スクリプトが Python だった状況の最小形）
import subprocess
import sys

label = sys.argv[1] if len(sys.argv) > 1 else "python"
subprocess.run(["php", "probe.php", label], check=False)
