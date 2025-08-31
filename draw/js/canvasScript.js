/**
 * Authors: Aryan Minhas (400591762), Alhan Walli (400554923), Marko Kosoric (400591276)
 * Date: February 27th, 2025
 * 
 * Description: This script handles the drawing and manipulation of shapes on a canvas, 
 * allowing users to select shapes, colors, and sizes, move them, clear the canvas, and undo actions.
 */

window.addEventListener("load", function() {
    // Retrieving Important DOM Elements
    const canvas = document.getElementById("myCanvas");
    canvas.width = 700; // Set explicit dimensions
    canvas.height = 700;
    const ctx = canvas.getContext("2d");
    const shapeSelect = document.getElementById("shapeSelect");
    const colorPicker = document.getElementById("colorPicker");
    const sizePicker = document.getElementById("sizePicker");
    const sizeValue = document.getElementById("sizeValue");
    const clearButton = document.getElementById("clearCanvas");
    const undoButton = document.getElementById("undo");
    const moveModeButton = document.getElementById("moveMode");

    let moveMode = false; // Flag for Move Mode
    let shapes = []; // Main Array of Shapes
    let selectedShape = null; // Selected Shape for Dragging
    let offsetX = 0, offsetY = 0;
    let isDragging = false;
    let justDragged = false;

    /**
     * Shape Class (Parent Class)
     * Represents a generic shape on the canvas.
     */
    class Shape {
        constructor(x, y, color, size, type) {
            this.x = x;
            this.y = y;
            this.color = color;
            this.size = size;
            this.type = type;
        }
        draw(ctx) {}
    }

    /**
     * Circle Class (Child Class of Shape)
     * Represents a circle on the canvas.
     */
    class Circle extends Shape {
        draw(ctx) {
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, 2 * Math.PI);
            ctx.fillStyle = this.color;
            ctx.fill();
            ctx.closePath();
        }
    }

    /**
     * Square Class (Child Class of Shape)
     * Represents a square on the canvas.
     */
    class Square extends Shape {
        draw(ctx) {
            const newSize = this.size * 1.5; 
            ctx.fillStyle = this.color;
            ctx.fillRect(this.x - newSize / 2, this.y - newSize / 2, newSize, newSize);
        }
    }
    
    
    

    /**
     * Triangle Class (Child Class of Shape)
     * Represents a triangle on the canvas.
     */
    class Triangle extends Shape {
        draw(ctx) {
            ctx.beginPath();
            ctx.moveTo(this.x, this.y - this.size);
            ctx.lineTo(this.x - this.size, this.y + this.size);
            ctx.lineTo(this.x + this.size, this.y + this.size);
            ctx.closePath();
            ctx.fillStyle = this.color;
            ctx.fill();
        }
    }

    /**
     * Redraws all shapes on the canvas.
     */
    function redrawCanvas() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        shapes.forEach(shape => shape.draw(ctx));
    }

    /**
     * Finds the closest shape to the given coordinates.
     * @param {number} x - The x-coordinate.
     * @param {number} y - The y-coordinate.
     * @returns {Shape|null} - The closest shape or null if none are close enough.
     */
    function getClosestShape(x, y) {
        let closestShape = null;
        let closestDistance = Infinity;

        for (let shape of shapes) {
            let dx = x - shape.x;
            let dy = y - shape.y;
            let distance = Math.sqrt(dx * dx + dy * dy);

            if (distance < 50 && distance < closestDistance) {
                closestDistance = distance;
                closestShape = shape;
            }
        }
        return closestShape;
    }

    /**
     * Loads saved settings (shape, color, size) from local storage.
     */
    function loadSettings() {
        const savedShape = localStorage.getItem("selectedShape");
        if (savedShape) shapeSelect.value = savedShape;
        
        const savedColor = localStorage.getItem("selectedColor");
        if (savedColor) colorPicker.value = savedColor;
        
        const savedSize = localStorage.getItem("selectedSize");
        if (savedSize) sizeValue.textContent = savedSize;
    }

    /**
     * Loads saved shapes from local storage and redraws the canvas.
     */
    function loadShapes() {
        const savedShapes = localStorage.getItem("shapes");
        if (savedShapes) {
            shapes = JSON.parse(savedShapes).map(shape => {
                switch (shape.type) {
                    case "circle": return new Circle(shape.x, shape.y, shape.color, shape.size, shape.type);
                    case "square": return new Square(shape.x, shape.y, shape.color, shape.size, shape.type);
                    case "triangle": return new Triangle(shape.x, shape.y, shape.color, shape.size, shape.type);
                    default: return null;
                }
            }).filter(shape => shape !== null);
            redrawCanvas();
        }
    }

    // Event Listeners for Canvas and Buttons
    canvas.addEventListener("mousedown", function(event) {
        const x = event.offsetX;
        const y = event.offsetY;
    
        if (moveMode) {
            // Try to select a shape for moving
            selectedShape = getClosestShape(x, y);
            if (selectedShape) {
                offsetX = x - selectedShape.x;
                offsetY = y - selectedShape.y;
                isDragging = true;
            }
        } else {
            // Place a new shape when move mode is OFF
            const shapeType = shapeSelect.value;
            const color = colorPicker.value;
            const size = parseInt(sizePicker.value);
            let shape;
    
            if (shapeType === "circle") shape = new Circle(x, y, color, size, "circle");
            else if (shapeType === "square") shape = new Square(x, y, color, size, "square");
            else if (shapeType === "triangle") shape = new Triangle(x, y, color, size, "triangle");
    
            if (shape) {
                shapes.push(shape);
                redrawCanvas();
                localStorage.setItem("shapes", JSON.stringify(shapes));
            }
        }
    });
    
    canvas.addEventListener("mousemove", function(event) {
        if (isDragging && selectedShape) {
            const x = event.offsetX;
            const y = event.offsetY;
            
            selectedShape.x = x - offsetX;
            selectedShape.y = y - offsetY;
    
            redrawCanvas();
        }
    });
    
    canvas.addEventListener("mouseup", function() {
        if (isDragging) {
            isDragging = false;
            selectedShape = null;
            localStorage.setItem("shapes", JSON.stringify(shapes)); // Save new positions
        }
    });

    moveModeButton.addEventListener("click", function() {
        moveMode = !moveMode;
        moveModeButton.classList.toggle("active", moveMode);
    });

    clearButton.addEventListener("click", function() {
        shapes = [];
        redrawCanvas();
        localStorage.removeItem("shapes");
    });

    undoButton.addEventListener("click", function() {
        shapes.pop();
        redrawCanvas();
        localStorage.setItem("shapes", JSON.stringify(shapes));
    });

    loadSettings();
    loadShapes();
});
