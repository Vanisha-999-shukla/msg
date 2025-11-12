# Excel Template for MCQ Upload

## File Format

Your Excel file should follow this exact format:

### Column Structure

| Column | Description | Example |
|--------|-------------|---------|
| A | Question | What is 2+2? |
| B | Option A | 3 |
| C | Option B | 4 |
| D | Option C | 5 |
| E | Option D | 6 |
| F | Correct Answer | 4 |

### Important Rules

1. **First Row is Headers** - The first row will be automatically skipped
2. **Correct Answer Must Match** - The correct answer in column F must exactly match one of the options (A, B, C, or D)
3. **No Empty Questions** - All columns must have values for a row to be processed
4. **File Size Limit** - Maximum 5MB

### Example Excel Content

```
Question                    | Option A | Option B | Option C | Option D | Correct Answer
----------------------------|----------|----------|----------|----------|---------------
What is 2+2?               | 3        | 4        | 5        | 6        | 4
What is the capital of India? | Mumbai | Delhi   | Kolkata  | Chennai  | Delhi
Simplify: 2x + 3x          | 2x       | 3x       | 5x       | x²       | 5x
```

### Creating Your Excel File

1. Open Excel or Google Sheets
2. Create headers in row 1: `Question | Option A | Option B | Option C | Option D | Correct Answer`
3. Add your questions starting from row 2
4. Save as `.xlsx` or `.xls` format
5. Upload via Admin Dashboard → Upload MCQs

### Tips

- Use clear, concise questions
- Make sure all options are different
- Double-check that the correct answer matches one of the four options exactly
- Test with a small file first (5-10 questions)

