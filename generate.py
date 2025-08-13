json_data = [
  
    {'name' : 'Artichoke', 'image' : 'https://images.unsplash.com/photo-1492015185162-70eff4d54ef5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YXJ0aWNob2tlJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy'},
    {'name' : 'Arugula', 'image' : 'https://images.unsplash.com/photo-1474600056930-615c3d706456?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8YXJ1Z3VsYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D'},
    {'name' : 'Asparagus', 'image' : 'https://images.unsplash.com/photo-1591726177513-478b79b1e8b8?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8YXNwYXJhZ3VzJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy'},
    {'name' : 'Beetroot', 'image' : 'https://images.unsplash.com/photo-1587486912758-4367d2015d6c?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8YmVldHJvb3QlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D'},
    {'name' : 'Bell Pepper', 'image' : 'https://images.unsplash.com/photo-1572721794563-b799a41226ac?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8YmVsbCUyMHBlcHBlciUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D'},
    {'name' : 'Bok Choy', 'image' : 'https://images.unsplash.com/photo-1585162535710-bb6a1bb0f1de?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Ym9rJTIwY2hveSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D'},
    {'name' : 'Broccoli', 'image' : 'https://images.unsplash.com/photo-1459411621453-7b03977f4bfc?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8YnJvY2NvbGklMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D'},
    {'name' : 'Brussels Sprouts', 'image' : 'https://images.unsplash.com/photo-1608813607499-eb4bb71fb428?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8YnJ1c3NlbHMlMjBzcHJvdXRzJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy'},
    {'name' : 'Cabbage', 'image' : 'https://images.unsplash.com/photo-1486328228599-85db4443971f?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Y2FiYmFnZSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D'},
    {'name' : 'Carrot', 'image' : 'https://images.unsplash.com/photo-1445282768818-728615cc910a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Y2Fycm90JTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy'},
    {'name' : 'Cauliflower', 'image' : 'https://images.unsplash.com/photo-1510627498534-cf7e9002facc?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Y2F1bGlmbG93ZXIlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D'},
    {'name' : 'Celery', 'image' : 'https://images.unsplash.com/photo-1580391564590-aeca65c5e2d3?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8Y2VsZXJ5JTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy'},
    {'name' : 'Chard', 'image' : 'https://images.unsplash.com/photo-1519995672084-d21490e86ba6?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8Y2hhcmQlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D'},
    {'name' : 'Chicory', 'image' : 'https://images.unsplash.com/photo-1664737904803-cf64b7158b7e?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Y2hpY29yeSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D'},
    {'name' : 'Collard Greens', 'image' : 'https://images.unsplash.com/photo-1504945005722-33670dcaf685?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Y29sbGFyZCUyMGdyZWVucyUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D'},
    {'name' : 'Corn', 'image' : 'https://images.unsplash.com/photo-1529358183242-45c61f3e1628?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Y29ybiUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D'},
    {'name' : 'Cucumber', 'image' : 'https://images.unsplash.com/photo-1531170887152-6b21ba4ce8ae?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Y3VjdW1iZXIlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D'},
    {'name' : 'Daikon Radish', 'image' : 'https://resources.commerceup.io/?key=https%3A%2F%2Fprod-admin-images.s3.ap-south-1.amazonaws.com%2FpWVdUiFHtKGqyJxESltt%2Fbanner%2Fimage-ZbPwIFboc.jpg&width=800&resourceKey=pWVdUiFHtKGqyJxESltt'},
    {'name' : 'Eggplant', 'image' : 'https://images.unsplash.com/photo-1528825950832-560a4a11473a?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8ZWdncGxhbnQlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D'},
    {'name' : 'Garlic', 'image' : 'https://images.unsplash.com/photo-1501420193726-1f65acd36cda?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Z2FybGljJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy'},
    {'name' : 'Ginger', 'image' : 'https://images.unsplash.com/photo-1599940859674-a7fef05b94ae?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Z2luZ2VyJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy'},
    {'name' : 'Green Beans', 'image' : 'https://images.unsplash.com/photo-1531857475897-48f2102b7566?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Z3JlZW4lMjBiZWFucyUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D'},
    {'name' : 'Kale', 'image' : 'https://images.unsplash.com/photo-1524179091875-bf99a9a6af57?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8a2FsZSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D'},
    {'name' : 'Kohlrabi', 'image' : 'https://images.unsplash.com/photo-1637426456082-e0b7c02daec5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTV8fGtvaGxyYWJpJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy'},
    {'name' : 'Leek', 'image' : 'https://images.unsplash.com/photo-1613782805532-cdd2cf1f5b7e?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8bGVlayUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D'},
    {'name' : 'Lettuce', 'image' : 'https://images.unsplash.com/photo-1589469224608-c84d02c71b94?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTN8fGxldHR1Y2UlMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D'},
    {'name' : 'Mushrooms', 'image' : 'https://images.unsplash.com/photo-1504545102780-26774c1bb073?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8bXVzaHJvb21zJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy'},
    {'name' : 'Okra', 'image' : 'https://images.unsplash.com/photo-1596119414117-b68577440d99?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8b2tyYSUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D'},
    {'name' : 'Onion', 'image' : 'https://images.unsplash.com/photo-1585849834908-3481231155e8?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8b25pb24lMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D'},
    {'name' : 'Parsnip', 'image' : 'https://images.unsplash.com/photo-1689585190611-2c5934aa6e97?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8cGFyc25pcCUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D'},
    {'name' : 'Potato', 'image' : 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8cG90YXRvJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy'},
    {'name' : 'Pumpkin', 'image' : 'https://images.unsplash.com/photo-1553175005-a1129d5c188c?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cHVtcGtpbiUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D'},
    {'name' : 'Radish', 'image' : 'https://images.unsplash.com/photo-1504945005722-33670dcaf685?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8cmFkaXNoJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy'},
    {'name' : 'Spinach', 'image' : 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8c3BpbmFjaCUyMHZlZ2V0YWJsZXxlbnwwfHwwfHx8Mg%3D%3D'},
    {'name' : 'Squash', 'image' : 'https://images.unsplash.com/photo-1509473878328-33e635818ee5?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8c3F1YXNoJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy'},
    {'name' : 'Tomato', 'image' : 'https://images.unsplash.com/photo-1517666005606-69dea9b54865?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8dG9tYXRvJTIwdmVnZXRhYmxlfGVufDB8fDB8fHwy'},
    {'name' : 'Zucchini', 'image' : 'https://images.unsplash.com/photo-1691480291894-75229c2bfd44?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8enVjY2hpbmklMjB2ZWdldGFibGV8ZW58MHx8MHx8fDI%3D'},


]

def generate_html_divs(json_data):
    html_output = ""
    
    for item in json_data:
        name = item.get('name')
        image = item.get('image')

        div_html = f"""
        <div class="col-md-4 mb-4">
            <div class="card h-100" data-name="{name}">
                <img src="{image}" class="card-img-top" alt="{name}">
                <div class="card-body">
                    <h5 class="card-title">{name}</h5>
                    <div class="mb-3">
                        <label for="daySelect-{name}" class="form-label">Select Day</label>
                        <select id="daySelect-{name}" class="form-select">
                            {"".join([f'<option value="Day {i}">Day {i}</option>' for i in range(1, 11)])}
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="timeSelect-{name}" class="form-label">Select Time</label>
                        <select id="timeSelect-{name}" class="form-select">
                            <option value="Pre-breakfast">Pre-breakfast</option>
                            <option value="Pre-workout">Pre-workout</option>
                            <option value="Post-workout">Post-workout</option>
                        </select>
                    </div>
                    <button type="button" class="btn btn-primary addToPlanBtn">Add to Plan</button>
                </div>
            </div>
        </div>
        """
        
        html_output += div_html

    return html_output

# Generate the HTML content
html_content = generate_html_divs(json_data)

# Wrap the generated content in a basic HTML structure, with Bootstrap and some custom styling
html_full = f"""
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generated Items</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEAg3QhqLMpG8r+Knujsl5/2b4E4pF2smPZZl5VoR0IbPTsFf5+gGiEjiCb6z" crossorigin="anonymous">
    <style>
        body {{
            padding: 20px;
            background-color: #f8f9fa;
        }}
        .card {{
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }}
        .card-img-top {{
            object-fit: cover;
            height: 200px;
        }}
        .addToPlanBtn {{
            margin-top: 10px;
            width: 100%;
        }}
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            {html_content}
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-mQ93tqbAqDXDZ8KewZIyyT9WfH9/cdEzR6pTB0k4Xl5h4vrFMwKVPp8Yr3lgI5gM" crossorigin="anonymous"></script>
</body>
</html>
"""

# Write the generated HTML to an external file
with open("generated_items.html", "w") as file:
    file.write(html_full)

print("HTML content with Bootstrap and custom styling written to 'generated_items.html'")
