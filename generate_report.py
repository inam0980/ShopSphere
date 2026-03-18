import os
import re

# Configuration
c = {
    'extensions': ['.php', '.css', '.js', '.html'],
    'exclude_dirs': ['.git', '.github', 'project_images', 'product_images', 'fonts', 'img', 'screenshot', 'node_modules', '.idea', '.vscode'],
    'exclude_files': [
        'CODE_REPORT.txt', 'generate_report.py', 'README.md', 'LICENSE', 'SETUP_CHECKLIST.md',
        'composer.lock', 'composer.json', '.DS_Store', 'Thumbs.db'
    ],
    'skip_content_files': [
        'jquery.min.js', 'bootstrap.min.js', 'font-awesome.min.css', 
        'nouislider.min.js', 'slick.min.js', 'sweetalert.min.js', 
        'jquery.payform.min.js', 'jquery.zoom.min.js', 'popper.min.js',
        'bootstrap.min.css', 'slick.css', 'slick-theme.css', 'nouislider.min.css',
        'Material+Icons.css', 'material-dashboard.css', 'material-dashboard.min.css',
        'black-dashboard.css', 'font-awesome.css', 'material-design-iconic-font.css',
        'material-design-iconic-font.min.css'
    ]
}

output_file = 'CODE_REPORT.txt'
project_root = '/Applications/XAMPP/xamppfiles/htdocs/cp'

def truncate_base64(content):
    """
    Truncates long base64 strings in data URIs to keep the report clean.
    Matches patterns like: data:image/png;base64,... or data:application/x-font-woff;charset=utf-8;base64,...
    """
    # Regex to find data URIs with base64 content
    # matches 'data:' followed by non-greedy characters until ';base64,'
    # Then matches the base64 content which may include whitespace/newlines
    pattern = r'(data:.*?;base64,)([a-zA-Z0-9+/=\s]{50,})'
    
    def replacer(match):
        header = match.group(1)
        # Check length of the actual base64 data (stripping whitespace to be sure)
        data = match.group(2)
        if len(data) > 100:
             return f'{header}[...BASE64 DATA TRUNCATED FOR REPORT...]'
        return match.group(0)
    
    return re.sub(pattern, replacer, content, flags=re.DOTALL)

def get_files_tree(startpath):
    tree_str = ""
    for root, dirs, files in os.walk(startpath):
        # Filter directories in-place
        dirs[:] = [d for d in dirs if d not in c['exclude_dirs']]
        
        level = root.replace(startpath, '').count(os.sep)
        indent = ' ' * 4 * (level)
        tree_str += '{}{}/\n'.format(indent, os.path.basename(root))
        subindent = ' ' * 4 * (level + 1)
        for f in files:
            if f not in c['exclude_files'] and not f.startswith('.'):
                if any(f.endswith(ext) for ext in c['extensions']):
                    tree_str += '{}{}\n'.format(subindent, f)
    return tree_str

def generate_report():
    with open(output_file, 'w', encoding='utf-8') as outfile:
        # 1. Write Header
        outfile.write("PROJECT CODE REPORT\n")
        outfile.write("===================\n\n")

        # 2. Write Folder Structure
        outfile.write("FOLDER STRUCTURE:\n")
        outfile.write("-----------------\n")
        outfile.write(get_files_tree(project_root))
        outfile.write("\n" + "="*50 + "\n\n")
        
        # 3. Write File Contents
        for root, dirs, files in os.walk(project_root):
            # Modify dirs in-place to skip excluded directories
            dirs[:] = [d for d in dirs if d not in c['exclude_dirs']]
            
            for file in files:
                if not any(file.endswith(ext) for ext in c['extensions']):
                    continue
                
                if file in c['exclude_files']:
                    continue

                # Skip hidden files
                if file.startswith('.'):
                    continue

                file_path = os.path.join(root, file)
                relative_path = os.path.relpath(file_path, project_root)
                
                outfile.write(f"START FILE: {relative_path}\n")
                outfile.write(f"{'-'*50}\n")
                
                # Check if file should be skipped for content (e.g. minified libs)
                if any(skip in file for skip in c['skip_content_files']) or file.endswith('.min.js') or file.endswith('.min.css'):
                     outfile.write("[CONTENT SKIPPED - LIBRARY FILE]\n")
                else:
                    try:
                        with open(file_path, 'r', encoding='utf-8', errors='ignore') as infile:
                            content = infile.read()
                            # Apply base64 truncation
                            content = truncate_base64(content)
                            outfile.write(content)
                    except Exception as e:
                        outfile.write(f"[ERROR READING FILE: {e}]")
                
                outfile.write(f"\n{'-'*50}\n")
                outfile.write(f"END FILE: {relative_path}\n\n")
                print(f"Processed: {relative_path}")

if __name__ == "__main__":
    generate_report()
    print(f"\nReport generated successfully: {output_file}")
