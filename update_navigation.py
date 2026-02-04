#!/usr/bin/env python3
"""
Script to update navigation structure across all HTML files to match the home page.
The navigation should be: Home, Courses (with dropdown), Services, About, Contact.
"""

import os
import re

def get_home_page_navigation():
    """Get the navigation structure from the home page."""
    try:
        with open('index.html', 'r', encoding='utf-8') as file:
            content = file.read()
        
        # Find the navigation section
        nav_pattern = r'(<ul class="tt-main-menu-list">.*?</ul>\s*<!-- End main menu list -->)'
        nav_match = re.search(nav_pattern, content, re.DOTALL)
        
        if nav_match:
            return nav_match.group(1)
        else:
            print("Could not find navigation in home page")
            return None
            
    except Exception as e:
        print(f"Error reading home page: {e}")
        return None

def update_navigation_in_file(file_path, home_nav):
    """Update the navigation structure in a single HTML file."""
    try:
        with open(file_path, 'r', encoding='utf-8') as file:
            content = file.read()
        
        # Pattern to find the existing navigation section
        nav_pattern = r'(<ul class="tt-main-menu-list">.*?</ul>\s*<!-- End main menu list -->)'
        
        # Check if the pattern exists in the file
        if re.search(nav_pattern, content, re.DOTALL):
            # Replace the existing navigation with the home page navigation
            new_content = re.sub(nav_pattern, home_nav, content, flags=re.DOTALL)
            
            # Update the active state based on the current page
            if 'portfolio' in file_path:
                # Set Courses as active for portfolio pages
                new_content = re.sub(r'<li><a href="index\.html">Home</a></li>', 
                                   '<li><a href="index.html">Home</a></li>', new_content)
                new_content = re.sub(r'<li class="tt-submenu-wrap tt-submenu-master">', 
                                   '<li class="tt-submenu-wrap tt-submenu-master active">', new_content)
            elif 'services' in file_path:
                # Set Services as active
                new_content = re.sub(r'<li><a href="services\.html">Services</a></li>', 
                                   '<li><a href="services.html">Services</a></li>', new_content)
                new_content = re.sub(r'<li><a href="services\.html">Services</a></li>', 
                                   '<li class="active"><a href="services.html">Services</a></li>', new_content)
            elif 'about-me' in file_path:
                # Set About as active
                new_content = re.sub(r'<li><a href="about-me\.html">About</a></li>', 
                                   '<li class="active"><a href="about-me.html">About</a></li>', new_content)
            elif 'contact' in file_path and 'contact' not in file_path.split('/')[-1].split('-'):
                # Set Contact as active (but not for contact-simple, contact-test)
                new_content = re.sub(r'<li><a href="contact\.html">Contact</a></li>', 
                                   '<li class="active"><a href="contact.html">Contact</a></li>', new_content)
            elif 'faq' in file_path:
                # Set FAQ as active
                new_content = re.sub(r'<li><a href="faq\.html">FAQ</a></li>', 
                                   '<li class="active"><a href="faq.html">FAQ</a></li>', new_content)
            elif 'single-project' in file_path:
                # Set Courses as active for single project pages
                new_content = re.sub(r'<li class="tt-submenu-wrap tt-submenu-master">', 
                                   '<li class="tt-submenu-wrap tt-submenu-master active">', new_content)
            else:
                # Set Home as active for other pages
                new_content = re.sub(r'<li><a href="index\.html">Home</a></li>', 
                                   '<li class="active"><a href="index.html">Home</a></li>', new_content)
            
            # Write the updated content back to the file
            with open(file_path, 'w', encoding='utf-8') as file:
                file.write(new_content)
            
            print(f"✓ Updated: {file_path}")
            return True
        else:
            print(f"- No navigation found: {file_path}")
            return False
            
    except Exception as e:
        print(f"✗ Error processing {file_path}: {e}")
        return False

def main():
    """Main function to process all HTML files."""
    print("Updating navigation structure in HTML files...")
    print("=" * 60)
    
    # Get the navigation structure from the home page
    home_nav = get_home_page_navigation()
    if not home_nav:
        print("Failed to get navigation from home page. Exiting.")
        return
    
    # Get all HTML files in the current directory
    html_files = [f for f in os.listdir('.') if f.endswith('.html')]
    
    # Skip the home page itself
    html_files = [f for f in html_files if f != 'index.html']
    
    updated_count = 0
    total_count = len(html_files)
    
    for html_file in html_files:
        if update_navigation_in_file(html_file, home_nav):
            updated_count += 1
    
    print("=" * 60)
    print(f"Navigation update complete!")
    print(f"Total HTML files processed: {total_count}")
    print(f"Files updated: {updated_count}")
    print(f"Files unchanged: {total_count - updated_count}")

if __name__ == "__main__":
    main()
