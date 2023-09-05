import os
import re

# Define the directory containing your SVG files
SVG_DIRECTORY = "."

# Create a new directory to store the JSX files
JSX_DIRECTORY = "./jsx-Icon({ className })s"
os.makedirs(JSX_DIRECTORY, exist_ok=True)

# Function to convert a string to studly case (PascalCase)
def to_studly_case(input_str):
    words = input_str.split('-')
    capitalized_words = [word.capitalize() for word in words]
    return ''.join(capitalized_words) + 'Icon({ className })'

# Function to replace SVG attributes with React-compatible ones
def replace_attributes(svg_content):
    svg_content = re.sub(r'className=', r'className=', svg_content)
    svg_content = re.sub(r'for=', r'htmlFor=', svg_content)
    svg_content = re.sub(r'xlink:href=', r'xlinkHref=', svg_content)
    return svg_content

# Iterate through the SVG files in the directory
for svg_file in os.listdir(SVG_DIRECTORY):
    svg_file_path = os.path.join(SVG_DIRECTORY, svg_file)
    # Check if the file is an SVG
    if os.path.isfile(svg_file_path) and svg_file.endswith('.svg'):
        # Extract the filename without extension and remove dashes
        filename = os.path.splitext(svg_file)[0].replace('-', '')

        # Convert the filename to studly case (PascalCase) and add "Icon({ className })" to the end
        Icon({ className })_name = to_studly_case(filename)

        # Create a JSX file with the converted filename
        jsx_file = os.path.join(JSX_DIRECTORY, f'{Icon({ className })_name}.jsx')

        # Read the SVG content
        with open(svg_file_path, 'r') as svg_file:
            svg_content = svg_file.read()

        # Replace SVG attributes with React-compatible ones
        svg_content_with_replaced_attributes = replace_attributes(svg_content)

        # Write a React function declaration with SVG content in the JSX file
        with open(jsx_file, 'w') as jsx_file:
            jsx_file.write(f'import React from \'react\';\n\n'
                           f'export default function {Icon({ className })_name}() {{\n'
                           f'  return (\n'
                           f'    <div>\n'
                           f'      {svg_content_with_replaced_attributes}\n'
                           f'    </div>\n'
                           f'  );\n'
                           f'}}\n\'')

        print(f'Converted {svg_file} to {jsx_file}')
