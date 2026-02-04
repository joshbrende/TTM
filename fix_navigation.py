#!/usr/bin/env python3
"""
Script to fix missing closing </li> tags for Home navigation items
in all HTML files. This ensures the Home link is properly formatted
and points directly to index.html without any dropdown functionality.
"""

import os
import re

def fix_navigation_in_file(file_path):
    """Fix the navigation structure in a single HTML file."""
    try:
        with open(file_path, 'r', encoding='utf-8') as file:
            content = file.read()
        
        # Pattern to find Home links that are missing closing </li> tag
        pattern = r'(<li><a href="index\.html">Home</a>)\s*\n\s*(<!-- Begin submenu)'
        replacement = r'\1</li>\n\n\t\t\t\t\t\t\t\t\t\t\t\t\2'
        
        # Check if the pattern exists in the file
        if re.search(pattern, content):
            # Apply the fix
            new_content = re.sub(pattern, replacement, content)
            
            # Write the fixed content back to the file
            with open(file_path, 'w', encoding='utf-8') as file:
                file.write(new_content)
            
            print(f"✓ Fixed: {file_path}")
            return True
        else:
            print(f"- No fix needed: {file_path}")
            return False
            
    except Exception as e:
        print(f"✗ Error processing {file_path}: {e}")
        return False

def main():
    """Main function to process all HTML files."""
    print("Fixing navigation structure in HTML files...")
    print("=" * 50)
    
    # Get all HTML files in the current directory
    html_files = [f for f in os.listdir('.') if f.endswith('.html')]
    
    fixed_count = 0
    total_count = len(html_files)
    
    for html_file in html_files:
        if fix_navigation_in_file(html_file):
            fixed_count += 1
    
    print("=" * 50)
    print(f"Processing complete!")
    print(f"Total HTML files: {total_count}")
    print(f"Files fixed: {fixed_count}")
    print(f"Files unchanged: {total_count - fixed_count}")

if __name__ == "__main__":
    main()
