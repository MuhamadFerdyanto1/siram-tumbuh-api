import zipfile
import xml.etree.ElementTree as ET
import sys

def read_docx(path):
    try:
        with zipfile.ZipFile(path) as docx:
            xml_content = docx.read('word/document.xml')
            tree = ET.XML(xml_content)
            # The namespace for w:p and w:t
            namespace = {'w': 'http://schemas.openxmlformats.org/wordprocessingml/2006/main'}
            text = []
            for paragraph in tree.findall('.//w:p', namespace):
                p_text = []
                for run in paragraph.findall('.//w:r', namespace):
                    for t in run.findall('.//w:t', namespace):
                        if t.text:
                            p_text.append(t.text)
                text.append(''.join(p_text))
            return '\n'.join(text)
    except Exception as e:
        return str(e)

if __name__ == "__main__":
    for arg in sys.argv[1:]:
        print(f"--- {arg} ---")
        print(read_docx(arg))
        print("\n")
