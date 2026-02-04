#!/usr/bin/env python3
"""
AI Training Program Image Generator
Creates AI-inspired backgrounds with relevant icons for each training program
"""

import os
from PIL import Image, ImageDraw, ImageFont
import math
import random

class AIImageGenerator:
    def __init__(self, output_dir="generated_images"):
        self.output_dir = output_dir
        self.width = 1920
        self.height = 1080
        
        # Create output directory
        os.makedirs(output_dir, exist_ok=True)
        
        # AI-inspired color palettes
        self.color_palettes = {
            'finance': ['#00d4ff', '#0099cc', '#006699', '#003366'],
            'hr': ['#ff6b6b', '#ff8e8e', '#ffb1b1', '#ffd4d4'],
            'marketing': ['#4ecdc4', '#44a08d', '#096a09', '#0f5132'],
            'management': ['#667eea', '#764ba2', '#f093fb', '#f5576c'],
            'sales': ['#ffecd2', '#fcb69f', '#ff9a9e', '#fecfef'],
            'customer_service': ['#a8edea', '#fed6e3', '#ffecd2', '#fcb69f'],
            'operations': ['#ff9a9e', '#fecfef', '#fecfef', '#fecfef'],
            'legal': ['#667eea', '#764ba2', '#f093fb', '#f5576c'],
            'real_estate': ['#ffecd2', '#fcb69f', '#ff9a9e', '#fecfef'],
            'insurance': ['#a8edea', '#fed6e3', '#ffecd2', '#fcb69f'],
            'retail': ['#ff9a9e', '#fecfef', '#fecfef', '#fecfef'],
            'manufacturing': ['#667eea', '#764ba2', '#f093fb', '#f5576c'],
            'cybersecurity': ['#ff6b6b', '#ff8e8e', '#ffb1b1', '#ffd4d4'],
            'healthcare': ['#4ecdc4', '#44a08d', '#096a09', '#0f5132'],
            'education': ['#a8edea', '#fed6e3', '#ffecd2', '#fcb69f'],
            'ai_agents': ['#667eea', '#764ba2', '#f093fb', '#f5576c'],
            'logistics': ['#ffecd2', '#fcb69f', '#ff9a9e', '#fecfef'],
            'energy': ['#4ecdc4', '#44a08d', '#096a09', '#0f5132'],
            'supply_chain': ['#a8edea', '#fed6e3', '#ffecd2', '#fcb69f']
        }
        
        # Course configurations
        self.courses = {
            'ai_finance': {
                'name': 'AI for Finance',
                'palette': 'finance',
                'icons': ['💰', '📊', '🧮'],
                'background_pattern': 'digital_currency'
            },
            'ai_hr': {
                'name': 'AI for HR',
                'palette': 'hr',
                'icons': ['👥', '🏢', '📋'],
                'background_pattern': 'network_nodes'
            },
            'ai_marketing': {
                'name': 'AI for Marketing',
                'palette': 'marketing',
                'icons': ['📈', '🎯', '📢'],
                'background_pattern': 'social_media'
            },
            'ai_management': {
                'name': 'AI Management Framework',
                'palette': 'management',
                'icons': ['⚙️', '🏗️', '📋'],
                'background_pattern': 'framework_grid'
            },
            'ai_sales': {
                'name': 'AI for Sales',
                'palette': 'sales',
                'icons': ['💼', '🤝', '📊'],
                'background_pattern': 'sales_funnel'
            },
            'ai_customer_service': {
                'name': 'AI for Customer Service',
                'palette': 'customer_service',
                'icons': ['🎧', '💬', '😊'],
                'background_pattern': 'support_tickets'
            },
            'ai_operations': {
                'name': 'AI for Operations',
                'palette': 'operations',
                'icons': ['🏭', '⚙️', '📈'],
                'background_pattern': 'operational_flow'
            },
            'ai_legal': {
                'name': 'AI for Legal',
                'palette': 'legal',
                'icons': ['⚖️', '📄', '🔨'],
                'background_pattern': 'legal_documents'
            },
            'ai_real_estate': {
                'name': 'AI for Real Estate',
                'palette': 'real_estate',
                'icons': ['🏠', '📍', '📊'],
                'background_pattern': 'property_layouts'
            },
            'ai_insurance': {
                'name': 'AI for Insurance',
                'palette': 'insurance',
                'icons': ['🛡️', '🔒', '📋'],
                'background_pattern': 'risk_assessment'
            },
            'ai_retail': {
                'name': 'AI for Retail',
                'palette': 'retail',
                'icons': ['🛒', '🏪', '📦'],
                'background_pattern': 'shopping_patterns'
            },
            'ai_manufacturing': {
                'name': 'AI for Manufacturing',
                'palette': 'manufacturing',
                'icons': ['🏭', '🤖', '✅'],
                'background_pattern': 'production_line'
            },
            'ai_cybersecurity': {
                'name': 'AI for Cybersecurity',
                'palette': 'cybersecurity',
                'icons': ['🔒', '🛡️', '📹'],
                'background_pattern': 'security_patterns'
            },
            'ai_healthcare': {
                'name': 'AI for Healthcare',
                'palette': 'healthcare',
                'icons': ['🏥', '❤️', '📊'],
                'background_pattern': 'medical_data'
            },
            'ai_education': {
                'name': 'AI for Education',
                'palette': 'education',
                'icons': ['📚', '🎓', '📖'],
                'background_pattern': 'learning_patterns'
            },
            'ai_agents': {
                'name': 'Building AI Agents',
                'palette': 'ai_agents',
                'icons': ['🤖', '🧠', '⚡'],
                'background_pattern': 'neural_networks'
            },
            'ai_logistics': {
                'name': 'AI for Logistics',
                'palette': 'logistics',
                'icons': ['🚚', '🗺️', '📦'],
                'background_pattern': 'supply_chain'
            },
            'ai_energy': {
                'name': 'AI for Energy',
                'palette': 'energy',
                'icons': ['⚡', '🌞', '🔋'],
                'background_pattern': 'energy_grid'
            },
            'ai_supply_chain': {
                'name': 'AI for Supply Chain',
                'palette': 'supply_chain',
                'icons': ['🔗', '🌐', '📈'],
                'background_pattern': 'connected_network'
            }
        }

    def create_ai_background(self, pattern_type, colors):
        """Create AI-inspired background pattern"""
        img = Image.new('RGB', (self.width, self.height), colors[0])
        draw = ImageDraw.Draw(img)
        
        if pattern_type == 'neural_networks':
            self.draw_neural_network(draw, colors)
        elif pattern_type == 'digital_currency':
            self.draw_digital_currency(draw, colors)
        elif pattern_type == 'network_nodes':
            self.draw_network_nodes(draw, colors)
        elif pattern_type == 'social_media':
            self.draw_social_media(draw, colors)
        elif pattern_type == 'framework_grid':
            self.draw_framework_grid(draw, colors)
        elif pattern_type == 'sales_funnel':
            self.draw_sales_funnel(draw, colors)
        elif pattern_type == 'support_tickets':
            self.draw_support_tickets(draw, colors)
        elif pattern_type == 'operational_flow':
            self.draw_operational_flow(draw, colors)
        elif pattern_type == 'legal_documents':
            self.draw_legal_documents(draw, colors)
        elif pattern_type == 'property_layouts':
            self.draw_property_layouts(draw, colors)
        elif pattern_type == 'risk_assessment':
            self.draw_risk_assessment(draw, colors)
        elif pattern_type == 'shopping_patterns':
            self.draw_shopping_patterns(draw, colors)
        elif pattern_type == 'production_line':
            self.draw_production_line(draw, colors)
        elif pattern_type == 'security_patterns':
            self.draw_security_patterns(draw, colors)
        elif pattern_type == 'medical_data':
            self.draw_medical_data(draw, colors)
        elif pattern_type == 'learning_patterns':
            self.draw_learning_patterns(draw, colors)
        elif pattern_type == 'supply_chain':
            self.draw_supply_chain(draw, colors)
        elif pattern_type == 'energy_grid':
            self.draw_energy_grid(draw, colors)
        elif pattern_type == 'connected_network':
            self.draw_connected_network(draw, colors)
        
        return img

    def draw_neural_network(self, draw, colors):
        """Draw neural network pattern"""
        # Draw connecting lines
        for i in range(0, self.width, 100):
            for j in range(0, self.height, 100):
                x1, y1 = i, j
                x2, y2 = i + random.randint(-50, 50), j + random.randint(-50, 50)
                draw.line([(x1, y1), (x2, y2)], fill=colors[1], width=2)
        
        # Draw nodes
        for i in range(0, self.width, 80):
            for j in range(0, self.height, 80):
                draw.ellipse([i-10, j-10, i+10, j+10], fill=colors[2])

    def draw_digital_currency(self, draw, colors):
        """Draw digital currency pattern"""
        # Draw currency symbols
        symbols = ['$', '€', '£', '¥', '₿']
        for i in range(0, self.width, 150):
            for j in range(0, self.height, 150):
                symbol = random.choice(symbols)
                draw.text((i, j), symbol, fill=colors[1], font=None)
        
        # Draw charts
        for i in range(0, self.width, 200):
            points = [(i, self.height//2)]
            for x in range(i, i+150, 10):
                y = self.height//2 + random.randint(-50, 50)
                points.append((x, y))
            draw.line(points, fill=colors[2], width=3)

    def draw_network_nodes(self, draw, colors):
        """Draw network nodes pattern"""
        # Draw organizational structure
        center_x, center_y = self.width//2, self.height//2
        draw.ellipse([center_x-30, center_y-30, center_x+30, center_y+30], fill=colors[1])
        
        # Draw connected nodes
        for angle in range(0, 360, 60):
            x = center_x + 150 * math.cos(math.radians(angle))
            y = center_y + 150 * math.sin(math.radians(angle))
            draw.ellipse([x-20, y-20, x+20, y+20], fill=colors[2])
            draw.line([(center_x, center_y), (x, y)], fill=colors[3], width=2)

    def draw_social_media(self, draw, colors):
        """Draw social media pattern"""
        # Draw social media icons
        icons = ['📱', '💬', '📷', '🎥', '📢']
        for i in range(0, self.width, 120):
            for j in range(0, self.height, 120):
                icon = random.choice(icons)
                draw.text((i, j), icon, fill=colors[1], font=None)
        
        # Draw analytics bars
        for i in range(0, self.width, 100):
            height = random.randint(20, 100)
            draw.rectangle([i, self.height-height, i+30, self.height], fill=colors[2])

    def draw_framework_grid(self, draw, colors):
        """Draw framework grid pattern"""
        # Draw grid lines
        for i in range(0, self.width, 50):
            draw.line([(i, 0), (i, self.height)], fill=colors[1], width=1)
        for j in range(0, self.height, 50):
            draw.line([(0, j), (self.width, j)], fill=colors[1], width=1)
        
        # Draw framework elements
        for i in range(0, self.width, 150):
            for j in range(0, self.height, 150):
                draw.rectangle([i, j, i+100, j+100], outline=colors[2], width=2)

    def draw_sales_funnel(self, draw, colors):
        """Draw sales funnel pattern"""
        # Draw funnel shape
        points = [
            (self.width//2 - 200, 100),
            (self.width//2 + 200, 100),
            (self.width//2 + 150, 300),
            (self.width//2 + 100, 500),
            (self.width//2 + 50, 700),
            (self.width//2, 900)
        ]
        draw.polygon(points, fill=colors[1])
        
        # Draw flow arrows
        for i in range(0, self.width, 100):
            draw.line([(i, 0), (i, self.height)], fill=colors[2], width=2)

    def draw_support_tickets(self, draw, colors):
        """Draw support tickets pattern"""
        # Draw ticket shapes
        for i in range(0, self.width, 120):
            for j in range(0, self.height, 80):
                draw.rectangle([i, j, i+100, j+60], fill=colors[1])
                draw.text((i+10, j+10), "Ticket", fill=colors[2], font=None)

    def draw_operational_flow(self, draw, colors):
        """Draw operational flow pattern"""
        # Draw flow arrows
        for i in range(0, self.width, 100):
            for j in range(0, self.height, 100):
                draw.line([(i, j), (i+50, j+50)], fill=colors[1], width=3)
                draw.polygon([(i+50, j+50), (i+40, j+40), (i+40, j+60)], fill=colors[2])

    def draw_legal_documents(self, draw, colors):
        """Draw legal documents pattern"""
        # Draw document shapes
        for i in range(0, self.width, 150):
            for j in range(0, self.height, 100):
                draw.rectangle([i, j, i+120, j+80], fill=colors[1])
                draw.text((i+10, j+10), "DOC", fill=colors[2], font=None)

    def draw_property_layouts(self, draw, colors):
        """Draw property layouts pattern"""
        # Draw house shapes
        for i in range(0, self.width, 200):
            for j in range(0, self.height, 150):
                # House roof
                draw.polygon([(i, j+50), (i+50, j), (i+100, j+50)], fill=colors[1])
                # House body
                draw.rectangle([i+10, j+50, i+90, j+120], fill=colors[2])

    def draw_risk_assessment(self, draw, colors):
        """Draw risk assessment pattern"""
        # Draw risk levels
        for i in range(0, self.width, 100):
            for j in range(0, self.height, 100):
                risk_level = random.randint(1, 5)
                color = colors[risk_level-1] if risk_level <= len(colors) else colors[0]
                draw.ellipse([i, j, i+50, j+50], fill=color)

    def draw_shopping_patterns(self, draw, colors):
        """Draw shopping patterns"""
        # Draw shopping cart icons
        for i in range(0, self.width, 120):
            for j in range(0, self.height, 100):
                draw.text((i, j), "🛒", fill=colors[1], font=None)

    def draw_production_line(self, draw, colors):
        """Draw production line pattern"""
        # Draw conveyor belt
        for i in range(0, self.width, 50):
            draw.rectangle([i, self.height//2-20, i+40, self.height//2+20], fill=colors[1])
        
        # Draw products
        for i in range(0, self.width, 80):
            draw.ellipse([i, self.height//2-10, i+20, self.height//2+10], fill=colors[2])

    def draw_security_patterns(self, draw, colors):
        """Draw security patterns"""
        # Draw locks
        for i in range(0, self.width, 100):
            for j in range(0, self.height, 100):
                draw.text((i, j), "🔒", fill=colors[1], font=None)
        
        # Draw security grid
        for i in range(0, self.width, 30):
            for j in range(0, self.height, 30):
                if random.random() > 0.7:
                    draw.rectangle([i, j, i+20, j+20], fill=colors[2])

    def draw_medical_data(self, draw, colors):
        """Draw medical data pattern"""
        # Draw heartbeat line
        points = []
        for x in range(0, self.width, 10):
            y = self.height//2 + 50 * math.sin(x/50)
            points.append((x, y))
        draw.line(points, fill=colors[1], width=3)
        
        # Draw medical cross
        for i in range(0, self.width, 150):
            for j in range(0, self.height, 150):
                draw.text((i, j), "🏥", fill=colors[2], font=None)

    def draw_learning_patterns(self, draw, colors):
        """Draw learning patterns"""
        # Draw books
        for i in range(0, self.width, 120):
            for j in range(0, self.height, 100):
                draw.text((i, j), "📚", fill=colors[1], font=None)
        
        # Draw learning path
        points = [(0, self.height//2)]
        for x in range(0, self.width, 50):
            y = self.height//2 + random.randint(-30, 30)
            points.append((x, y))
        draw.line(points, fill=colors[2], width=3)

    def draw_supply_chain(self, draw, colors):
        """Draw supply chain pattern"""
        # Draw chain links
        for i in range(0, self.width, 80):
            for j in range(0, self.height, 60):
                draw.ellipse([i, j, i+40, j+20], fill=colors[1])
                draw.ellipse([i+20, j, i+60, j+20], fill=colors[1])

    def draw_energy_grid(self, draw, colors):
        """Draw energy grid pattern"""
        # Draw lightning bolts
        for i in range(0, self.width, 120):
            for j in range(0, self.height, 100):
                draw.text((i, j), "⚡", fill=colors[1], font=None)
        
        # Draw grid lines
        for i in range(0, self.width, 100):
            draw.line([(i, 0), (i, self.height)], fill=colors[2], width=2)

    def draw_connected_network(self, draw, colors):
        """Draw connected network pattern"""
        # Draw network nodes
        nodes = []
        for i in range(0, self.width, 150):
            for j in range(0, self.height, 150):
                nodes.append((i, j))
                draw.ellipse([i-15, j-15, i+15, j+15], fill=colors[1])
        
        # Draw connections
        for i, node1 in enumerate(nodes):
            for node2 in nodes[i+1:]:
                if random.random() > 0.7:
                    draw.line([node1, node2], fill=colors[2], width=1)

    def add_icons(self, img, icons, colors):
        """Add relevant icons to the image"""
        draw = ImageDraw.Draw(img)
        
        # Add main icon in center
        center_x, center_y = self.width//2, self.height//2
        main_icon = icons[0] if icons else "🤖"
        draw.text((center_x-50, center_y-50), main_icon, fill=colors[1], font=None)
        
        # Add secondary icons around
        for i, icon in enumerate(icons[1:], 1):
            angle = (i * 120) * math.pi / 180
            x = center_x + 200 * math.cos(angle)
            y = center_y + 200 * math.sin(angle)
            draw.text((x-25, y-25), icon, fill=colors[2], font=None)

    def generate_course_image(self, course_key):
        """Generate image for a specific course"""
        course = self.courses[course_key]
        colors = self.color_palettes[course['palette']]
        
        # Create background
        img = self.create_ai_background(course['background_pattern'], colors)
        
        # Add icons
        self.add_icons(img, course['icons'], colors)
        
        # Save image
        filename = f"{course_key}.jpg"
        filepath = os.path.join(self.output_dir, filename)
        img.save(filepath, 'JPEG', quality=95)
        
        print(f"Generated: {filename} - {course['name']}")
        return filepath

    def generate_all_images(self):
        """Generate images for all courses"""
        print("Generating AI training program images...")
        
        for course_key in self.courses.keys():
            self.generate_course_image(course_key)
        
        print(f"\nAll images generated in: {self.output_dir}")

if __name__ == "__main__":
    generator = AIImageGenerator()
    generator.generate_all_images()
